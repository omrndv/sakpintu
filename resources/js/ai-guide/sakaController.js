/**
 * Persistent Cross-Page Controller for Saka — Live Voice AI Co-Pilot & Agentic Guided Navigation.
 * Persists workflow steps, pending cross-page highlights, conversation history, and voice state
 * across Laravel MPA page navigations via sessionStorage.
 */

import { buildRegistryPayload, findTargetMeta } from './registry';
import { SakaSpotlightEngine } from './spotlightEngine';
import { SakaVoicePipeline } from './voicePipeline';

const STORAGE_KEY = 'sakpintu.saka.state.v1';

export function registerSakaAssistant(Alpine) {
    Alpine.data('sakaLiveAssistant', (config = {}) => {
        let voice = null;
        let spotlight = null;

        return {
            chatUrl: config.chatUrl || '/api/ai-assistant/chat',
            ttsUrl: config.ttsUrl || '/api/ai-assistant/tts',
            csrfToken: config.csrfToken || '',

            panelOpen: false,
            state: 'idle', // 'idle' | 'listening' | 'thinking' | 'speaking' | 'guiding'
            handsFree: false,
            draft: '',
            interimText: '',
            subtitle: 'Halo! Aku Saka. Mau cari layanan apa di Sakpintu? Bilang saja, nanti Saka arahkan layarnya!',
            errorText: '',
            busy: false,
            voiceSupported: true,
            bars: [0.22, 0.34, 0.48, 0.62, 0.44, 0.3, 0.2],

            history: [],
            activeWorkflow: null,
            activeStep: null,
            guidingActive: false,
            dodgeLeft: false,

            init() {
                voice = new SakaVoicePipeline({
                    ttsUrl: this.ttsUrl,
                    csrfToken: this.csrfToken,
                    onStateChange: (nextState) => {
                        if (nextState === 'idle' && this.guidingActive) {
                            this.state = 'guiding';
                        } else {
                            this.state = nextState;
                        }
                    },
                    onLevels: (levels) => {
                        this.bars = levels;
                    },
                    onInterimTranscript: (text) => {
                        this.interimText = text;
                    },
                    onFinalTranscript: (text) => {
                        this.interimText = '';
                        this.sendMessage(text, { fromVoice: true });
                    },
                    onSpeakStart: (spoken) => {
                        this.subtitle = spoken;
                        this.state = 'speaking';
                    },
                    onSpeakEnd: () => {
                        this.state = this.guidingActive ? 'guiding' : 'idle';
                    },
                    onError: (msg) => {
                        this.errorText = msg;
                        setTimeout(() => { this.errorText = ''; }, 5000);
                    },
                });
                this.voiceSupported = voice.speechSupported;

                spotlight = new SakaSpotlightEngine({
                    onNext: () => this.advanceWorkflow(),
                    onRepeatVoice: () => {
                        const text = this.activeStep?.instruction || this.subtitle;
                        if (text) voice?.speak(text, { resumeHandsFreeAfter: this.handsFree });
                    },
                    onClose: () => this.clearGuide(true),
                    onTargetRectChange: (rect) => {
                        if (!rect) {
                            this.dodgeLeft = false;
                            return;
                        }
                        const nearBottomRight = rect.right > window.innerWidth - 260 && rect.bottom > window.innerHeight - 190;
                        this.dodgeLeft = nearBottomRight;
                    },
                });

                this.hydratePersistentState();
            },

            savePersistentState(extra = {}) {
                try {
                    const payload = {
                        history: this.history.slice(-10),
                        activeWorkflow: this.activeWorkflow,
                        pendingHighlight: extra.pendingHighlight ?? null,
                        handsFree: this.handsFree,
                        subtitle: this.subtitle,
                        autoSpeakOnLoad: extra.autoSpeakOnLoad ?? null,
                    };
                    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
                } catch {}
            },

            async hydratePersistentState() {
                let saved = null;
                try {
                    const raw = sessionStorage.getItem(STORAGE_KEY);
                    if (raw) saved = JSON.parse(raw);
                } catch {}

                if (!saved) return;

                if (Array.isArray(saved.history)) {
                    this.history = saved.history.slice(-10);
                }
                if (typeof saved.subtitle === 'string' && saved.subtitle) {
                    this.subtitle = saved.subtitle;
                }
                this.handsFree = Boolean(saved.handsFree);

                const currentPath = window.location.pathname;

                // Resume active multi-step workflow on this page
                if (saved.activeWorkflow?.steps?.length) {
                    this.activeWorkflow = saved.activeWorkflow;
                    const idx = saved.activeWorkflow.currentIndex || 0;
                    const step = saved.activeWorkflow.steps[idx];
                    if (step && this.pathsMatch(step.path, currentPath)) {
                        this.savePersistentState({ pendingHighlight: null, autoSpeakOnLoad: null });
                        await this.presentStep(step, idx, saved.activeWorkflow.steps.length, saved.autoSpeakOnLoad || step.instruction);
                        return;
                    }
                }

                // Resume single pending cross-page highlight
                if (saved.pendingHighlight && this.pathsMatch(saved.pendingHighlight.path, currentPath)) {
                    const hl = saved.pendingHighlight;
                    this.savePersistentState({ pendingHighlight: null, autoSpeakOnLoad: null });
                    await this.presentSingleHighlight(hl, saved.autoSpeakOnLoad || hl.instruction);
                    return;
                }

                if (saved.autoSpeakOnLoad) {
                    const spoken = saved.autoSpeakOnLoad;
                    this.savePersistentState({ autoSpeakOnLoad: null });
                    voice?.speak(spoken, { resumeHandsFreeAfter: this.handsFree });
                }
            },

            pathsMatch(targetPath, currentPathname) {
                if (!targetPath) return true;
                const cleanTarget = targetPath.split('?')[0].replace(/\/+$/, '') || '/';
                const cleanCurrent = (currentPathname || '/').split('?')[0].replace(/\/+$/, '') || '/';
                if (cleanTarget === cleanCurrent) return true;
                // Allow /diagnosa to match /portal-warga/diagnosa etc.
                if (cleanCurrent.endsWith(cleanTarget) && cleanTarget !== '/') return true;
                return false;
            },

            openPanel() {
                this.panelOpen = true;
                this.$nextTick(() => window.refreshLucideIcons?.());
            },

            closePanel() {
                this.panelOpen = false;
            },

            toggleLiveVoice() {
                this.errorText = '';
                if (this.handsFree || this.state === 'listening') {
                    this.handsFree = false;
                    voice?.stopListening(true);
                    voice?.stopSpeaking();
                    this.savePersistentState();
                    return;
                }

                this.panelOpen = true;
                this.handsFree = true;
                this.savePersistentState();

                if (this.history.length === 0) {
                    const greeting = 'Halo! Ada yang bisa Saka bantu di Sakpintu hari ini? Mau cari layanan apa, nanti Saka arahkan langsung layarnya ya!';
                    this.subtitle = greeting;
                    voice?.speak(greeting, { resumeHandsFreeAfter: true });
                } else {
                    voice?.startListening(true);
                }
            },

            pushToTalk() {
                this.errorText = '';
                if (this.state === 'listening') {
                    voice?.stopListening(false);
                    return;
                }
                voice?.startListening(this.handsFree);
            },

            stopVoice() {
                this.handsFree = false;
                voice?.stopSpeaking();
                voice?.stopListening(true);
                this.savePersistentState();
            },

            async sendMessage(rawText = null, { fromVoice = false } = {}) {
                const text = (rawText !== null ? rawText : this.draft).trim();
                if (!text || this.busy) return;

                if (rawText === null) {
                    this.draft = '';
                }
                this.errorText = '';
                this.busy = true;
                this.state = 'thinking';
                this.subtitle = 'Sebentar ya, Saka cek dulu...';

                this.history.push({ role: 'user', text });
                this.history = this.history.slice(-10);

                try {
                    const res = await fetch(this.chatUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({
                            message: text,
                            current_pathname: window.location.pathname,
                            history: this.history.slice(0, -1),
                            registry: buildRegistryPayload(),
                        }),
                    });

                    if (!res.ok) {
                        throw new Error('Server error');
                    }

                    const data = await res.json();
                    const reply = (data.reply || 'Siap! Saka bantu arahkan ya.').trim();
                    const toolCalls = Array.isArray(data.tool_calls) ? data.tool_calls : [];

                    this.history.push({ role: 'model', text: reply });
                    this.history = this.history.slice(-10);
                    this.subtitle = reply;
                    this.savePersistentState();

                    const navigated = await this.executeToolCalls(toolCalls, reply);

                    if (!navigated) {
                        if (fromVoice || this.handsFree) {
                            voice?.speak(reply, { resumeHandsFreeAfter: this.handsFree });
                        } else {
                            this.state = this.guidingActive ? 'guiding' : 'idle';
                        }
                    }
                } catch {
                    this.errorText = 'Koneksi ke Saka terganggu. Coba lagi sebentar ya.';
                    this.state = this.guidingActive ? 'guiding' : 'idle';
                } finally {
                    this.busy = false;
                }
            },

            async executeToolCalls(toolCalls, spokenReply) {
                if (!toolCalls.length) return false;

                for (const call of toolCalls) {
                    const { name, args = {} } = call;

                    if (name === 'clear_guide') {
                        this.clearGuide(false);
                        continue;
                    }

                    if (name === 'navigate_to_page' && args.path) {
                        if (!this.pathsMatch(args.path, window.location.pathname)) {
                            this.savePersistentState({ autoSpeakOnLoad: spokenReply });
                            this.navigateSmooth(args.path);
                            return true;
                        }
                        continue;
                    }

                    if (name === 'focus_and_highlight' && args.targetId) {
                        const meta = findTargetMeta(args.targetId);
                        const targetPath = args.path || meta?.path || window.location.pathname;
                        const hl = {
                            path: targetPath,
                            targetId: args.targetId,
                            title: args.title || meta?.label || 'Panduan Saka',
                            instruction: args.instruction || meta?.desc || 'Silakan klik area yang disorot ini.',
                            badgeText: args.badgeText || 'Panduan Saka',
                            position: args.position || 'auto',
                        };

                        if (!this.pathsMatch(targetPath, window.location.pathname)) {
                            this.activeWorkflow = null;
                            this.savePersistentState({ pendingHighlight: hl, autoSpeakOnLoad: spokenReply });
                            this.navigateSmooth(targetPath);
                            return true;
                        }

                        this.activeWorkflow = null;
                        await this.presentSingleHighlight(hl, null);
                        continue;
                    }

                    if (name === 'start_guided_workflow' && Array.isArray(args.steps) && args.steps.length > 0) {
                        const workflow = {
                            workflowName: args.workflowName || 'Panduan SAKPINTU',
                            steps: args.steps,
                            currentIndex: 0,
                        };
                        this.activeWorkflow = workflow;
                        const first = workflow.steps[0];

                        if (first.path && !this.pathsMatch(first.path, window.location.pathname)) {
                            this.savePersistentState({ autoSpeakOnLoad: spokenReply });
                            this.navigateSmooth(first.path);
                            return true;
                        }

                        this.savePersistentState();
                        await this.presentStep(first, 0, workflow.steps.length, null);
                        continue;
                    }
                }

                return false;
            },

            async presentSingleHighlight(hl, speakAfter = null) {
                this.activeStep = hl;
                this.guidingActive = true;
                this.panelOpen = false; // Shrink into Floating Mini Voice Pill so spotlight stays unobstructed!
                this.state = 'guiding';

                const ok = await spotlight?.highlight({
                    ...hl,
                    stepNumber: 1,
                    totalSteps: 1,
                    onUserClickTarget: () => {
                        this.clearGuide(false);
                    },
                });

                if (!ok) {
                    this.guidingActive = false;
                    this.state = 'idle';
                } else if (speakAfter) {
                    voice?.speak(speakAfter, { resumeHandsFreeAfter: this.handsFree });
                }
            },

            async presentStep(step, index, total, speakAfter = null) {
                this.activeStep = step;
                this.guidingActive = true;
                this.panelOpen = false; // Shrink cleanly into Floating Mini Voice Pill
                this.state = 'guiding';

                const ok = await spotlight?.highlight({
                    ...step,
                    stepNumber: index + 1,
                    totalSteps: total,
                    onUserClickTarget: () => {
                        // Queue next step immediately so even a full-page link click auto-advances cleanly!
                        this.advanceWorkflow({ triggeredByClick: true });
                    },
                });

                if (!ok) {
                    this.guidingActive = false;
                    this.state = 'idle';
                } else if (speakAfter) {
                    voice?.speak(speakAfter, { resumeHandsFreeAfter: this.handsFree });
                }
            },

            async advanceWorkflow({ triggeredByClick = false } = {}) {
                if (!this.activeWorkflow?.steps?.length) {
                    this.clearGuide(false);
                    return;
                }

                const nextIdx = (this.activeWorkflow.currentIndex || 0) + 1;
                if (nextIdx >= this.activeWorkflow.steps.length) {
                    const doneMsg = 'Mantap! Semua langkah panduannya sudah selesai. Kalau mau dibantu lagi tinggal panggil Saka ya!';
                    this.clearGuide(false);
                    this.subtitle = doneMsg;
                    if (this.handsFree || triggeredByClick) {
                        voice?.speak(doneMsg, { resumeHandsFreeAfter: this.handsFree });
                    }
                    return;
                }

                this.activeWorkflow.currentIndex = nextIdx;
                const nextStep = this.activeWorkflow.steps[nextIdx];
                const stepVoice = `Bagus! Sekarang langkah ${nextIdx + 1}: ${nextStep.instruction}`;

                if (nextStep.path && !this.pathsMatch(nextStep.path, window.location.pathname)) {
                    this.savePersistentState({ autoSpeakOnLoad: stepVoice });
                    if (!triggeredByClick) {
                        this.navigateSmooth(nextStep.path);
                    }
                    return;
                }

                this.savePersistentState();
                await this.presentStep(nextStep, nextIdx, this.activeWorkflow.steps.length, stepVoice);
            },

            clearGuide(announce = false) {
                spotlight?.clear();
                this.guidingActive = false;
                this.activeWorkflow = null;
                this.activeStep = null;
                this.dodgeLeft = false;
                if (this.state === 'guiding') {
                    this.state = 'idle';
                }
                this.savePersistentState({ pendingHighlight: null, autoSpeakOnLoad: null });
                if (announce) {
                    voice?.stopSpeaking();
                }
            },

            navigateSmooth(path) {
                if (typeof window.sakpintuGo === 'function') {
                    window.sakpintuGo(path);
                } else {
                    window.location.href = path;
                }
            },

            stateLabel() {
                if (this.state === 'listening') return 'Mendengarkan...';
                if (this.state === 'thinking') return 'Berpikir...';
                if (this.state === 'speaking') return 'Berbicara...';
                if (this.state === 'guiding') return 'Memandu Layar';
                return 'Siap Membantu';
            },
        };
    });
}
