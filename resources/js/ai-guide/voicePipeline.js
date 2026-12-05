/**
 * Real-Time Indonesian Voice Pipeline for Saka Co-Pilot:
 * - Web Audio API microphone visualizer (7 live bars) + RMS Barge-In detection
 * - SpeechRecognition (id-ID) supporting Hands-Free Live Mode & Push-to-Talk
 * - Neural TTS via /api/ai-assistant/tts (ElevenLabs / Gemini TTS) with instant Web Speech id-ID fallback
 */

export class SakaVoicePipeline {
    constructor(options = {}) {
        this.ttsUrl = options.ttsUrl || '/api/ai-assistant/tts';
        this.csrfToken = options.csrfToken || '';
        this.onStateChange = options.onStateChange || (() => {});
        this.onLevels = options.onLevels || (() => {});
        this.onInterimTranscript = options.onInterimTranscript || (() => {});
        this.onFinalTranscript = options.onFinalTranscript || (() => {});
        this.onSpeakStart = options.onSpeakStart || (() => {});
        this.onSpeakEnd = options.onSpeakEnd || (() => {});
        this.onError = options.onError || (() => {});

        this.recognition = null;
        this.mediaStream = null;
        this.audioContext = null;
        this.analyser = null;
        this.levelFrameId = null;
        this.currentAudio = null;
        this.currentAudioUrl = null;
        this.ttsAbortController = null;

        this.isListening = false;
        this.isSpeaking = false;
        this.handsFree = false;
        this.bargeInFrames = 0;

        this.speechSupported = Boolean(window.SpeechRecognition || window.webkitSpeechRecognition);
        this.synthSupported = Boolean('speechSynthesis' in window);
        this.preferredVoice = null;

        if (this.synthSupported) {
            this.loadPreferredIndonesianVoice();
            window.speechSynthesis.onvoiceschanged = () => this.loadPreferredIndonesianVoice();
        }
    }

    loadPreferredIndonesianVoice() {
        const voices = window.speechSynthesis?.getVoices?.() || [];
        if (!voices.length) return;

        const idVoices = voices.filter((v) =>
            (v.lang || '').toLowerCase().startsWith('id')
            || (v.name || '').toLowerCase().includes('indonesia')
        );

        const rank = (v) => {
            const n = (v.name || '').toLowerCase();
            if (n.includes('gadis') && n.includes('natural')) return 100;
            if (n.includes('ardi') && n.includes('natural')) return 95;
            if (n.includes('google') && n.includes('indonesia')) return 90;
            if (n.includes('gadis') || n.includes('damayanti')) return 85;
            if (n.includes('natural') || n.includes('neural')) return 80;
            return 50;
        };

        idVoices.sort((a, b) => rank(b) - rank(a));
        this.preferredVoice = idVoices[0] || null;
    }

    async ensureMicVisualizer() {
        if (this.analyser && this.mediaStream) return true;
        if (!navigator.mediaDevices?.getUserMedia) return false;

        try {
            this.mediaStream = await navigator.mediaDevices.getUserMedia({
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true,
                },
            });
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            this.audioContext = new AudioCtx();
            const source = this.audioContext.createMediaStreamSource(this.mediaStream);
            this.analyser = this.audioContext.createAnalyser();
            this.analyser.fftSize = 64;
            this.analyser.smoothingTimeConstant = 0.72;
            source.connect(this.analyser);
            this.startVisualizerLoop();
            return true;
        } catch {
            return false;
        }
    }

    startVisualizerLoop() {
        if (this.levelFrameId) cancelAnimationFrame(this.levelFrameId);
        const data = new Uint8Array(this.analyser ? this.analyser.frequencyBinCount : 16);

        const tick = () => {
            if (!this.analyser) {
                this.onLevels([0.2, 0.2, 0.2, 0.2, 0.2, 0.2, 0.2]);
                return;
            }
            this.analyser.getByteFrequencyData(data);

            const bars = [];
            let energySum = 0;
            for (let i = 0; i < 7; i++) {
                const idx = Math.min(data.length - 1, i * 2 + 1);
                const val = data[idx] / 255;
                energySum += val;
                bars.push(Math.max(0.16, Math.min(1, val * 1.45)));
            }
            this.onLevels(bars);

            // Real-time Barge-In / Interrupt if user speaks loudly over Saka in Hands-Free mode
            const avgEnergy = energySum / 7;
            if (this.isSpeaking && this.handsFree) {
                if (avgEnergy > 0.24) {
                    this.bargeInFrames++;
                    if (this.bargeInFrames >= 9) {
                        this.bargeInFrames = 0;
                        this.stopSpeaking();
                        this.startListening(true);
                    }
                } else {
                    this.bargeInFrames = Math.max(0, this.bargeInFrames - 1);
                }
            } else {
                this.bargeInFrames = 0;
            }

            if (this.isListening || this.handsFree) {
                this.levelFrameId = requestAnimationFrame(tick);
            } else {
                this.onLevels([0.18, 0.18, 0.18, 0.18, 0.18, 0.18, 0.18]);
            }
        };

        this.levelFrameId = requestAnimationFrame(tick);
    }

    stopMicStream() {
        if (this.levelFrameId) {
            cancelAnimationFrame(this.levelFrameId);
            this.levelFrameId = null;
        }
        if (this.mediaStream) {
            this.mediaStream.getTracks().forEach((t) => t.stop());
            this.mediaStream = null;
        }
        if (this.audioContext) {
            this.audioContext.close().catch(() => {});
            this.audioContext = null;
        }
        this.analyser = null;
        this.onLevels([0.18, 0.18, 0.18, 0.18, 0.18, 0.18, 0.18]);
    }

    async startListening(handsFree = false) {
        this.handsFree = handsFree;

        // Barge-in immediately if Saka is currently speaking
        if (this.isSpeaking) {
            this.stopSpeaking();
        }

        if (!this.speechSupported) {
            this.onError('Browser ini belum mendukung pengenalan suara langsung. Silakan ketik pesan ke Saka di bawah.');
            return false;
        }

        await this.ensureMicVisualizer();
        if (this.audioContext?.state === 'suspended') {
            this.audioContext.resume().catch(() => {});
        }
        if (this.analyser) {
            this.startVisualizerLoop();
        }

        try {
            if (this.recognition) {
                try { this.recognition.abort(); } catch {}
            }

            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            const rec = new SpeechRec();
            rec.lang = 'id-ID';
            rec.interimResults = true;
            rec.continuous = false;
            rec.maxAlternatives = 1;

            let latestFinal = '';

            rec.onstart = () => {
                this.isListening = true;
                this.onStateChange('listening');
            };

            rec.onspeechstart = () => {
                if (this.isSpeaking) {
                    this.stopSpeaking();
                }
            };

            rec.onresult = (event) => {
                let interim = '';
                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcript = event.results[i][0]?.transcript || '';
                    if (event.results[i].isFinal) {
                        latestFinal += transcript + ' ';
                    } else {
                        interim += transcript;
                    }
                }
                const preview = (latestFinal + interim).trim();
                if (preview) {
                    this.onInterimTranscript(preview);
                }
            };

            rec.onerror = (event) => {
                this.isListening = false;
                if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                    this.handsFree = false;
                    this.stopMicStream();
                    this.onError('Izin mikrofon ditolak. Aktifkan izin mikrofon di browser atau ketik langsung ke Saka.');
                    this.onStateChange('idle');
                    return;
                }
                if (event.error === 'no-speech' && this.handsFree && !this.isSpeaking) {
                    setTimeout(() => {
                        if (this.handsFree && !this.isSpeaking && !this.isListening) {
                            this.startListening(true);
                        }
                    }, 350);
                    return;
                }
                this.onStateChange('idle');
            };

            rec.onend = () => {
                this.isListening = false;
                const finalClean = latestFinal.trim();
                if (finalClean) {
                    this.onFinalTranscript(finalClean);
                } else if (this.handsFree && !this.isSpeaking) {
                    setTimeout(() => {
                        if (this.handsFree && !this.isSpeaking && !this.isListening) {
                            this.startListening(true);
                        }
                    }, 400);
                } else if (!this.isSpeaking) {
                    this.onStateChange('idle');
                }
            };

            this.recognition = rec;
            rec.start();
            return true;
        } catch {
            this.isListening = false;
            this.onError('Gagal memulai mikrofon. Coba klik lagi atau ketik pesan Anda.');
            return false;
        }
    }

    stopListening(disableHandsFree = true) {
        if (disableHandsFree) {
            this.handsFree = false;
        }
        this.isListening = false;
        if (this.recognition) {
            try { this.recognition.stop(); } catch {}
            this.recognition = null;
        }
        if (disableHandsFree) {
            this.stopMicStream();
            if (!this.isSpeaking) {
                this.onStateChange('idle');
            }
        }
    }

    stopSpeaking() {
        if (this.ttsAbortController) {
            this.ttsAbortController.abort();
            this.ttsAbortController = null;
        }
        if (this.currentAudio) {
            try {
                this.currentAudio.pause();
                this.currentAudio.currentTime = 0;
            } catch {}
            this.currentAudio = null;
        }
        if (this.currentAudioUrl) {
            URL.revokeObjectURL(this.currentAudioUrl);
            this.currentAudioUrl = null;
        }
        if (this.synthSupported) {
            try { window.speechSynthesis.cancel(); } catch {}
        }
        if (this.isSpeaking) {
            this.isSpeaking = false;
            this.onSpeakEnd();
        }
    }

    async speak(text, { resumeHandsFreeAfter = true } = {}) {
        const clean = (text || '').trim();
        if (!clean) return;

        // Pause STT while Saka speaks to avoid echo loop (Web Audio RMS still monitors barge-in!)
        if (this.recognition) {
            try { this.recognition.abort(); } catch {}
            this.isListening = false;
        }
        this.stopSpeaking();

        this.isSpeaking = true;
        this.onSpeakStart(clean);
        this.onStateChange('speaking');

        const finish = () => {
            this.isSpeaking = false;
            this.onSpeakEnd();
            if (resumeHandsFreeAfter && this.handsFree) {
                setTimeout(() => {
                    if (this.handsFree && !this.isSpeaking && !this.isListening) {
                        this.startListening(true);
                    }
                }, 260);
            } else {
                this.onStateChange('idle');
            }
        };

        // 1. Try Server Neural TTS (ElevenLabs / Gemini TTS)
        try {
            this.ttsAbortController = new AbortController();
            const res = await fetch(this.ttsUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    Accept: 'audio/mpeg, audio/wav, application/json',
                },
                body: JSON.stringify({ text: clean.slice(0, 450) }),
                signal: this.ttsAbortController.signal,
            });

            if (res.status === 200) {
                const blob = await res.blob();
                if (blob.size > 256) {
                    const url = URL.createObjectURL(blob);
                    this.currentAudioUrl = url;
                    const audio = new Audio(url);
                    this.currentAudio = audio;

                    await new Promise((resolve) => {
                        audio.onended = resolve;
                        audio.onerror = resolve;
                        audio.play().catch(resolve);
                    });

                    if (this.currentAudio === audio) {
                        finish();
                    }
                    return;
                }
            }
        } catch (err) {
            if (err?.name === 'AbortError') {
                return;
            }
        }

        // 2. Instant Graceful Fallback: Browser Web Speech Synthesis (id-ID Neural/Local)
        if (!this.synthSupported) {
            finish();
            return;
        }

        try {
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(clean);
            utter.lang = 'id-ID';
            utter.rate = 1.03;
            utter.pitch = 1.04;
            if (this.preferredVoice) {
                utter.voice = this.preferredVoice;
            }
            utter.onend = () => {
                if (this.isSpeaking) finish();
            };
            utter.onerror = () => {
                if (this.isSpeaking) finish();
            };
            window.speechSynthesis.speak(utter);
        } catch {
            finish();
        }
    }

    destroy() {
        this.handsFree = false;
        this.stopSpeaking();
        this.stopListening(true);
    }
}
