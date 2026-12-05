/**
 * SAKPINTU Pusat Edukasi Warga — Alpine Components & Scoped Motion
 * Namespace storage: sakpintu:education:v1 (synthetic learning progress only; zero PII).
 */

const STORAGE_KEY = 'sakpintu:education:v1';

function readEduStorage() {
    try {
        const raw = window.localStorage?.getItem(STORAGE_KEY);
        if (!raw) {
            return { studied: [], checklist: [], completedScenarios: [] };
        }
        const parsed = JSON.parse(raw);
        return {
            studied: Array.isArray(parsed?.studied) ? parsed.studied.filter((v) => typeof v === 'string') : [],
            checklist: Array.isArray(parsed?.checklist) ? parsed.checklist.filter((v) => typeof v === 'string') : [],
            completedScenarios: Array.isArray(parsed?.completedScenarios)
                ? parsed.completedScenarios.filter((v) => typeof v === 'string')
                : [],
        };
    } catch (_) {
        return { studied: [], checklist: [], completedScenarios: [] };
    }
}

function writeEduStorage(payload) {
    try {
        window.localStorage?.setItem(STORAGE_KEY, JSON.stringify({
            studied: payload.studied || [],
            checklist: payload.checklist || [],
            completedScenarios: payload.completedScenarios || [],
        }));
    } catch (_) {
        // Graceful no-op when storage is disabled or quota exceeded
    }
}

function initEducationReveals() {
    const page = document.querySelector('.edu-page');
    if (!page) return;

    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || typeof IntersectionObserver === 'undefined') {
        page.querySelectorAll('.edu-reveal').forEach((el) => el.classList.add('is-visible'));
        return;
    }

    page.classList.add('edu-motion-ready');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -40px 0px', threshold: 0.08 }
    );

    page.querySelectorAll('.edu-reveal').forEach((el) => observer.observe(el));
}

export function registerEducationCenter(Alpine) {
    Alpine.data('sakpintuEducation', (config) => ({
        rawQuery: config.initialQuery || '',
        query: (config.initialQuery || '').trim().toLowerCase(),
        activeCategory: config.initialCategory || 'semua',
        modules: Array.isArray(config.modules) ? config.modules : [],
        totalChecklist: Number(config.totalChecklist || 5),
        debounceTimer: null,

        studiedModules: [],
        checkedItems: [],
        completedScenarios: [],

        activeScenario: config.defaultScenario || 'dompet-hilang',
        scenarioSteps: {},
        scenarioAnswers: {},
        scenarioFeedback: {},

        openFaq: config.defaultFaq || null,

        init() {
            const saved = readEduStorage();
            this.studiedModules = saved.studied;
            this.checkedItems = saved.checklist;
            this.completedScenarios = saved.completedScenarios;

            this.$nextTick(() => {
                initEducationReveals();
                window.refreshLucideIcons?.();
            });
        },

        persist() {
            writeEduStorage({
                studied: this.studiedModules,
                checklist: this.checkedItems,
                completedScenarios: this.completedScenarios,
            });
        },

        handleSearchInput() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.query = this.rawQuery.trim().toLowerCase();
            }, 120);
        },

        clearSearch() {
            clearTimeout(this.debounceTimer);
            this.rawQuery = '';
            this.query = '';
        },

        applyQuickQuery(term) {
            clearTimeout(this.debounceTimer);
            this.activeCategory = 'semua';
            this.rawQuery = term;
            this.query = term.trim().toLowerCase();
        },

        setCategory(catId) {
            this.activeCategory = catId;
        },

        resetFilters() {
            this.clearSearch();
            this.activeCategory = 'semua';
        },

        isModuleVisible(slug) {
            const mod = this.modules.find((m) => m.slug === slug);
            if (!mod) return true;

            const matchCategory = this.activeCategory === 'semua' || mod.category === this.activeCategory;
            if (!matchCategory) return false;

            if (!this.query) return true;
            const tokens = this.query.split(/\s+/).filter(Boolean);
            return tokens.every((token) => mod.haystack.includes(token));
        },

        get visibleCount() {
            return this.modules.filter((m) => this.isModuleVisible(m.slug)).length;
        },

        toggleStudied(slug) {
            if (this.studiedModules.includes(slug)) {
                this.studiedModules = this.studiedModules.filter((s) => s !== slug);
            } else {
                this.studiedModules = [...this.studiedModules, slug];
            }
            this.persist();
        },

        toggleChecklist(id) {
            if (this.checkedItems.includes(id)) {
                this.checkedItems = this.checkedItems.filter((item) => item !== id);
            } else {
                this.checkedItems = [...this.checkedItems, id];
            }
            this.persist();
        },

        get checklistProgress() {
            if (this.totalChecklist <= 0) return 0;
            return Math.round((this.checkedItems.length / this.totalChecklist) * 100);
        },

        isPathStepDone(index) {
            return this.checkedItems.length > index;
        },

        // Civic Quest Simulator methods
        selectScenario(id) {
            this.activeScenario = id;
            if (typeof this.scenarioSteps[id] !== 'number') {
                this.scenarioSteps[id] = 0;
            }
        },

        scenarioStep(id) {
            return typeof this.scenarioSteps[id] === 'number' ? this.scenarioSteps[id] : 0;
        },

        scenarioPercent(id, total) {
            const step = this.scenarioStep(id);
            if (step >= total) return 100;
            return Math.round(((step + 1) / total) * 100);
        },

        selectedOption(id, stepIdx) {
            return this.scenarioAnswers[`${id}:${stepIdx}`] || null;
        },

        currentFeedback(id, stepIdx) {
            return this.scenarioFeedback[`${id}:${stepIdx}`] || null;
        },

        chooseOption(id, stepIdx, optionId, quality, text, badge) {
            const key = `${id}:${stepIdx}`;
            this.scenarioAnswers = { ...this.scenarioAnswers, [key]: optionId };
            this.scenarioFeedback = {
                ...this.scenarioFeedback,
                [key]: { quality, text, badge },
            };
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        nextScenarioStep(id, nextStep) {
            this.scenarioSteps = { ...this.scenarioSteps, [id]: nextStep };
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        finishScenario(id, totalSteps) {
            this.scenarioSteps = { ...this.scenarioSteps, [id]: totalSteps };
            if (!this.completedScenarios.includes(id)) {
                this.completedScenarios = [...this.completedScenarios, id];
                this.persist();
            }
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        resetSingleScenario(id) {
            this.scenarioSteps = { ...this.scenarioSteps, [id]: 0 };
            const nextAnswers = { ...this.scenarioAnswers };
            const nextFeedback = { ...this.scenarioFeedback };
            Object.keys(nextAnswers).forEach((k) => {
                if (k.startsWith(`${id}:`)) delete nextAnswers[k];
            });
            Object.keys(nextFeedback).forEach((k) => {
                if (k.startsWith(`${id}:`)) delete nextFeedback[k];
            });
            this.scenarioAnswers = nextAnswers;
            this.scenarioFeedback = nextFeedback;
        },

        resetSimulator() {
            this.scenarioSteps = {};
            this.scenarioAnswers = {};
            this.scenarioFeedback = {};
            this.completedScenarios = [];
            this.persist();
        },

        resetAllProgress() {
            this.studiedModules = [];
            this.checkedItems = [];
            this.completedScenarios = [];
            this.scenarioSteps = {};
            this.scenarioAnswers = {};
            this.scenarioFeedback = {};
            this.persist();
        },
    }));

    Alpine.data('sakpintuEducationDetail', (config) => ({
        slug: config.slug,
        isStudied: false,

        init() {
            const saved = readEduStorage();
            this.isStudied = saved.studied.includes(this.slug);
        },

        toggleStudied() {
            const saved = readEduStorage();
            if (saved.studied.includes(this.slug)) {
                saved.studied = saved.studied.filter((s) => s !== this.slug);
                this.isStudied = false;
            } else {
                saved.studied = [...saved.studied, this.slug];
                this.isStudied = true;
            }
            writeEduStorage(saved);
        },
    }));
}
