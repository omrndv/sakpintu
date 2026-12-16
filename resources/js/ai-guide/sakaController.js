/**
 * Persistent Cross-Page Controller for Unified Saka AI (Voice + Text + Spotlight Guide)
 * and Live CS Handover Widget (Bottom-Right Single Widget).
 */

import { buildRegistryPayload, findTargetMeta } from './registry';
import { SakaSpotlightEngine } from './spotlightEngine';
import { SakaVoicePipeline } from './voicePipeline';

const STORAGE_KEY = 'sakpintu.saka.state.v2';
const TEASER_DISMISSED_KEY = 'sakpintu.saka.teaserDismissed';
const CHAT_TOKEN_KEY = 'sakpintu_chat_token';
const CHAT_USER_KEY = 'sakpintu_chat_user_id';

function nowTimeStr() {
    try {
        return new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(new Date());
    } catch {
        return '';
    }
}

function defaultWelcomeMessage() {
    return {
        id: 'saka-welcome',
        role: 'bot',
        text: 'Halo! Saya Saka, Asisten AI SAKPINTU. Tanyakan syarat dokumen, tarif resmi, lokasi instansi, atau tekan ikon mikrofon untuk berbicara langsung. Jika butuh petugas manusia, klik "Alihkan ke Agen CS".',
        time: nowTimeStr(),
        unsatisfied: false,
        suggestEscalation: false,
    };
}

export function registerSakaAssistant(Alpine) {
    Alpine.data('sakaLiveAssistant', (config = {}) => {
        let voice = null;
        let spotlight = null;

        return {
            chatUrl: config.chatUrl || '/api/ai-assistant/chat',
            ttsUrl: config.ttsUrl || '/api/ai-assistant/tts',
            csInitUrl: config.csInitUrl || '/api/chat/init',
            csPollUrl: config.csPollUrl || '/api/chat/messages',
            csSendUrl: config.csSendUrl || '/api/chat/send',
            csRequestAgentUrl: config.csRequestAgentUrl || '/api/chat/request-agent',
            csResetUrl: config.csResetUrl || '/api/chat/reset',
            csrfToken: config.csrfToken || '',
            currentUserId: String(config.currentUserId ?? 'guest'),

            // Unified Widget State
            panelOpen: false,
            mode: 'ai', // 'ai' | 'cs'
            state: 'idle', // 'idle' | 'listening' | 'thinking' | 'speaking' | 'guiding'
            handsFree: false,
            draft: '',
            interimText: '',
            subtitle: 'Halo! Aku Saka. Mau cari layanan apa di Sakpintu? Bilang saja, nanti Saka arahkan layarnya!',
            errorText: '',
            busy: false,
            voiceSupported: true,
            bars: [0.22, 0.34, 0.48, 0.62, 0.44, 0.3, 0.2],

            // Saka AI Conversation + Guided Workflow State
            history: [],
            aiMessages: [defaultWelcomeMessage()],
            activeWorkflow: null,
            activeStep: null,
            guidingActive: false,

            // Live CS Handover State
            csToken: '',
            csSession: null,
            csMessages: [],
            csPollTimer: null,
            csBusy: false,

            // Proactive Launcher Teaser Bubble State
            teaserDismissed: false,
            teaserVisible: false,
            teaserIndex: 0,
            teaserTimer: null,
            teaserPrompts: [
                'Bingung syarat KTP atau SIM?',
                'Cek tarif resmi & hindari pungli',
                'Tanya atau ngobrol langsung dengan Saka',
            ],

            init() {
                // Prevent inheriting a stale chat session when user logs in / registers as a different account
                try {
                    const lastUser = localStorage.getItem(CHAT_USER_KEY);
                    if (lastUser !== null && lastUser !== this.currentUserId) {
                        localStorage.removeItem(CHAT_TOKEN_KEY);
                    }
                    localStorage.setItem(CHAT_USER_KEY, this.currentUserId);
                    this.csToken = localStorage.getItem(CHAT_TOKEN_KEY) || '';
                } catch {}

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
                        this.mode = 'ai';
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
                    onTargetRectChange: () => {},
                });

                this.hydratePersistentState();
                this.initTeaserBubble();
            },

            initTeaserBubble() {
                try {
                    if (sessionStorage.getItem(TEASER_DISMISSED_KEY) === '1') {
                        this.teaserDismissed = true;
                        return;
                    }
                } catch {}

                setTimeout(() => {
                    if (this.teaserDismissed || this.panelOpen || this.guidingActive) return;
                    this.teaserVisible = true;
                    if (this.teaserTimer) clearInterval(this.teaserTimer);
                    this.teaserTimer = setInterval(() => {
                        if (this.panelOpen || this.guidingActive || this.teaserDismissed) return;
                        this.teaserIndex = (this.teaserIndex + 1) % this.teaserPrompts.length;
                    }, 5200);
                }, 1400);
            },

            dismissTeaser() {
                this.teaserDismissed = true;
                this.teaserVisible = false;
                if (this.teaserTimer) {
                    clearInterval(this.teaserTimer);
                    this.teaserTimer = null;
                }
                try {
                    sessionStorage.setItem(TEASER_DISMISSED_KEY, '1');
                } catch {}
            },

            savePersistentState(extra = {}) {
                try {
                    const payload = {
                        mode: this.mode,
                        history: this.history.slice(-10),
                        aiMessages: this.aiMessages.slice(-20),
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

                if (saved.mode === 'cs' || saved.mode === 'ai') {
                    this.mode = saved.mode;
                }
                if (Array.isArray(saved.history)) {
                    this.history = saved.history.slice(-10);
                }
                if (Array.isArray(saved.aiMessages) && saved.aiMessages.length > 0) {
                    this.aiMessages = saved.aiMessages.slice(-20);
                }
                if (typeof saved.subtitle === 'string' && saved.subtitle) {
                    this.subtitle = saved.subtitle;
                }
                this.handsFree = Boolean(saved.handsFree);

                const currentPath = window.location.pathname;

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
                if (cleanCurrent.endsWith(cleanTarget) && cleanTarget !== '/') return true;
                return false;
            },

            async openPanel(preferredMode = null) {
                if (preferredMode === 'ai' || preferredMode === 'cs') {
                    this.mode = preferredMode;
                }
                this.panelOpen = true;
                if (this.mode === 'cs') {
                    await this.initCsSession();
                    this.startCsPolling();
                }
                this.$nextTick(() => {
                    window.refreshLucideIcons?.();
                    this.scrollFeedBottom();
                });
            },

            closePanel() {
                this.panelOpen = false;
                this.stopCsPolling();
            },

            toggleLiveVoice() {
                this.errorText = '';
                this.mode = 'ai';
                this.stopCsPolling();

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
                this.mode = 'ai';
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

            shouldSuggestEscalation(replyText, toolCalls) {
                if (Array.isArray(toolCalls) && toolCalls.length > 0) {
                    return false;
                }
                const lower = String(replyText || '').toLowerCase();
                return (
                    lower.includes('maaf') ||
                    lower.includes('tidak tahu') ||
                    lower.includes('belum tahu') ||
                    lower.includes('kurang yakin') ||
                    lower.includes('tidak menemukan') ||
                    lower.includes('agen cs') ||
                    lower.includes('petugas') ||
                    lower.includes('bilang saja, nanti saka arahkan')
                );
            },

            markUnsatisfied(msg) {
                if (!msg) return;
                msg.unsatisfied = true;
                msg.suggestEscalation = true;
                this.savePersistentState();
                this.$nextTick(() => {
                    window.refreshLucideIcons?.();
                    this.scrollFeedBottom();
                });
            },

            async handleSubmit() {
                if (this.mode === 'cs') {
                    await this.sendCsMessage();
                } else {
                    await this.sendMessage();
                }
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

                this.aiMessages.push({
                    id: 'u-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6),
                    role: 'user',
                    text,
                    time: nowTimeStr(),
                });
                this.aiMessages = this.aiMessages.slice(-20);
                this.$nextTick(() => this.scrollFeedBottom());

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

                    this.aiMessages.push({
                        id: 'b-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6),
                        role: 'bot',
                        text: reply,
                        time: nowTimeStr(),
                        unsatisfied: false,
                        suggestEscalation: this.shouldSuggestEscalation(reply, toolCalls),
                    });
                    this.aiMessages = this.aiMessages.slice(-20);
                    this.savePersistentState();

                    this.$nextTick(() => {
                        window.refreshLucideIcons?.();
                        this.scrollFeedBottom();
                    });

                    const navigated = await this.executeToolCalls(toolCalls, reply);

                    if (!navigated) {
                        if (fromVoice || this.handsFree) {
                            voice?.speak(reply, { resumeHandsFreeAfter: this.handsFree });
                        } else {
                            this.state = this.guidingActive ? 'guiding' : 'idle';
                        }
                    }
                } catch {
                    this.errorText = 'Koneksi ke Saka AI terganggu. Anda bisa mencoba lagi atau langsung alihkan ke Agen CS.';
                    this.aiMessages.push({
                        id: 'err-' + Date.now(),
                        role: 'bot',
                        text: 'Maaf, Saka belum dapat memproses pertanyaan tersebut saat ini. Anda dapat langsung mengalihkan percakapan ini ke Agen CS SAKPINTU.',
                        time: nowTimeStr(),
                        unsatisfied: false,
                        suggestEscalation: true,
                    });
                    this.state = this.guidingActive ? 'guiding' : 'idle';
                    this.$nextTick(() => {
                        window.refreshLucideIcons?.();
                        this.scrollFeedBottom();
                    });
                } finally {
                    this.busy = false;
                }
            },

            // =================================================================
            // LIVE CS HANDOVER METHODS (Preserves AI History Above!)
            // =================================================================
            buildAiContextSummary() {
                const userTurns = this.aiMessages
                    .filter((m) => m.id !== 'saka-welcome')
                    .slice(-6)
                    .map((m) => `${m.role === 'user' ? 'Warga' : 'Saka AI'}: ${m.text}`);
                return userTurns.join('\n').slice(0, 1100);
            },

            async escalateToCs() {
                if (this.csBusy) return;
                this.stopVoice();
                this.errorText = '';
                this.mode = 'cs';
                this.csBusy = true;
                this.savePersistentState();

                try {
                    await this.initCsSession();
                    const res = await fetch(this.csRequestAgentUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                            'X-Chat-Token': this.csToken || '',
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({
                            context_summary: this.buildAiContextSummary(),
                        }),
                    });
                    const data = await res.json();
                    this.applyCsPayload(data);
                    this.startCsPolling();
                    this.$nextTick(() => {
                        window.refreshLucideIcons?.();
                        this.scrollFeedBottom();
                    });
                } catch {
                    this.errorText = 'Gagal menghubungkan ke Agen CS. Coba lagi sebentar.';
                } finally {
                    this.csBusy = false;
                }
            },

            switchToAiMode() {
                this.stopCsPolling();
                this.mode = 'ai';
                this.savePersistentState();
                this.$nextTick(() => {
                    window.refreshLucideIcons?.();
                    this.scrollFeedBottom();
                });
            },

            async initCsSession() {
                try {
                    const res = await fetch(this.csInitUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                            'X-Chat-Token': this.csToken || '',
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({}),
                    });
                    const data = await res.json();
                    this.applyCsPayload(data);
                } catch {}
            },

            applyCsPayload(data) {
                if (!data?.session) return;
                const prevLen = this.csMessages.length;
                this.csSession = data.session;
                this.csToken = data.session.token;
                try {
                    localStorage.setItem(CHAT_TOKEN_KEY, this.csToken);
                } catch {}
                // Filter out initial bot greeting from CS feed because Saka AI history is already shown above
                this.csMessages = (data.messages || []).filter((m) => m.sender_type !== 'bot');
                if (this.csMessages.length !== prevLen) {
                    this.$nextTick(() => {
                        window.refreshLucideIcons?.();
                        this.scrollFeedBottom();
                    });
                }
            },

            startCsPolling() {
                this.stopCsPolling();
                this.csPollTimer = setInterval(() => this.pollCs(), 2500);
            },

            stopCsPolling() {
                if (this.csPollTimer) {
                    clearInterval(this.csPollTimer);
                    this.csPollTimer = null;
                }
            },

            async pollCs() {
                if (!this.panelOpen || this.mode !== 'cs' || !this.csToken || document.hidden) return;
                try {
                    const res = await fetch(this.csPollUrl, {
                        headers: {
                            Accept: 'application/json',
                            'X-Chat-Token': this.csToken,
                        },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    this.applyCsPayload(data);
                } catch {}
            },

            async sendCsMessage() {
                const body = this.draft.trim();
                if (!body || this.csBusy) return;
                this.csBusy = true;
                this.draft = '';
                this.errorText = '';
                try {
                    const res = await fetch(this.csSendUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                            'X-Chat-Token': this.csToken || '',
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({ body }),
                    });
                    const data = await res.json();
                    this.applyCsPayload(data);
                } catch {
                    this.errorText = 'Pesan gagal dikirim ke Agen CS. Silakan coba lagi.';
                } finally {
                    this.csBusy = false;
                }
            },

            async resetConversation() {
                this.stopVoice();
                this.stopCsPolling();
                this.clearGuide(false);
                this.mode = 'ai';
                this.history = [];
                this.aiMessages = [defaultWelcomeMessage()];
                this.subtitle = 'Halo! Aku Saka. Mau cari layanan apa di Sakpintu? Bilang saja, nanti Saka arahkan layarnya!';
                this.csMessages = [];
                this.csSession = null;

                if (this.csToken) {
                    try {
                        const res = await fetch(this.csResetUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                                'X-Chat-Token': this.csToken || '',
                                Accept: 'application/json',
                            },
                            body: JSON.stringify({}),
                        });
                        const data = await res.json();
                        if (data?.session?.token) {
                            this.csToken = data.session.token;
                            localStorage.setItem(CHAT_TOKEN_KEY, this.csToken);
                        }
                    } catch {}
                }

                this.savePersistentState({ pendingHighlight: null, autoSpeakOnLoad: null });
                this.$nextTick(() => {
                    window.refreshLucideIcons?.();
                    this.scrollFeedBottom();
                });
            },

            scrollFeedBottom() {
                const el = this.$refs.chatFeed;
                if (el) el.scrollTop = el.scrollHeight;
            },

            formatBody(raw) {
                const text = String(raw ?? '');
                const escaped = text
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
                return escaped
                    .replace(/^[ \t]*[\*\-][ \t]+/gm, '• ')
                    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                    .replace(/(^|[^*])\*([^\s*\n][^*\n]*?)\*(?!\*)/g, '$1<em>$2</em>');
            },

            // =================================================================
            // AGENTIC SPOTLIGHT & WORKFLOW EXECUTION
            // =================================================================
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
                this.panelOpen = false;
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
                this.panelOpen = false;
                this.state = 'guiding';

                const ok = await spotlight?.highlight({
                    ...step,
                    stepNumber: index + 1,
                    totalSteps: total,
                    onUserClickTarget: () => {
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
                if (this.mode === 'cs') {
                    if (this.csSession?.status === 'assigned_cs') {
                        return 'Terhubung langsung dengan Agen CS';
                    }
                    if (this.csSession?.status === 'waiting_cs') {
                        return 'Menunggu Agen CS masuk...';
                    }
                    if (this.csSession?.status === 'closed') {
                        return 'Sesi CS selesai';
                    }
                    return 'Live Chat Agen CS';
                }
                if (this.state === 'listening') return 'Mendengarkan suara...';
                if (this.state === 'thinking') return 'Saka sedang berpikir...';
                if (this.state === 'speaking') return 'Saka sedang berbicara...';
                if (this.state === 'guiding') return 'Memandu layar Anda';
                return 'Asisten AI & Suara';
            },
        };
    });
}
