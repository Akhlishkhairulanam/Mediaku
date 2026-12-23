import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Evaluasi aturan show_if dari REST API Telehealth dosen.
 * Mendukung: equals, in, includes, filled, any, all.
 */
function evaluateShowIf(rule, answers) {
    if (!rule || typeof rule !== 'object') {
        return true;
    }

    if (Array.isArray(rule.all)) {
        return rule.all.every((sub) => evaluateShowIf(sub, answers));
    }

    if (Array.isArray(rule.any)) {
        return rule.any.some((sub) => evaluateShowIf(sub, answers));
    }

    const field = rule.field || rule.question_id || rule.id;
    if (!field) {
        return true;
    }

    const val = answers[field];

    if (Object.prototype.hasOwnProperty.call(rule, 'equals')) {
        if (val === null || val === undefined) return rule.equals === null || rule.equals === undefined;
        return String(val) === String(rule.equals);
    }

    if (Array.isArray(rule.in)) {
        if (val === null || val === undefined) return false;
        return rule.in.some((candidate) => String(val) === String(candidate));
    }

    if (Object.prototype.hasOwnProperty.call(rule, 'includes')) {
        if (!Array.isArray(val)) return false;
        return val.some((item) => String(item) === String(rule.includes));
    }

    if (Object.prototype.hasOwnProperty.call(rule, 'filled')) {
        const filled = isFilled(val);
        return rule.filled ? filled : !filled;
    }

    return true;
}

function isFilled(value) {
    if (value === null || value === undefined) return false;
    if (typeof value === 'string') return value.trim() !== '';
    if (Array.isArray(value)) return value.length > 0;
    return true;
}

/**
 * Normalisasi struktur error API (mendukung object map maupun array of {field, message}).
 */
function normalizeApiErrors(rawErrors) {
    if (!rawErrors || typeof rawErrors !== 'object') {
        return {};
    }

    if (Array.isArray(rawErrors)) {
        const mapped = {};
        rawErrors.forEach((item, idx) => {
            if (item && typeof item === 'object') {
                const field = item.field || item.question_id || item.id || `error_${idx}`;
                const msg = item.message || item.pesan || item.error || '';
                if (msg) mapped[field] = msg;
            }
        });
        return mapped;
    }

    const mapped = {};
    Object.entries(rawErrors).forEach(([key, val]) => {
        if (Array.isArray(val)) {
            if (val.length > 0) mapped[key] = String(val[0]);
        } else if (val !== null && val !== undefined && String(val).trim() !== '') {
            mapped[key] = String(val);
        }
    });
    return mapped;
}

/**
 * Ekstrak daftar opsi pertanyaan, termasuk sintesis skala min..max bila API tidak mengirim options.
 */
function extractQuestionOptions(q) {
    const opts = q.options || q.opsi || [];
    if (Array.isArray(opts) && opts.length > 0) {
        return opts;
    }

    const type = String(q.type || q.tipe || '').toLowerCase();
    if (type === 'scale' && q.min !== undefined && q.max !== undefined) {
        const min = Number(q.min);
        const max = Number(q.max);
        if (!Number.isNaN(min) && !Number.isNaN(max) && max >= min && (max - min) <= 20) {
            const labelMin = q.label_min || q.min_label || '';
            const labelMax = q.label_max || q.max_label || '';
            const generated = [];
            for (let i = min; i <= max; i++) {
                let label = String(i);
                if (i === min && labelMin) label = `${i} — ${labelMin}`;
                else if (i === max && labelMax) label = `${i} — ${labelMax}`;
                generated.push({ value: i, label });
            }
            return generated;
        }
    }

    return [];
}

/**
 * Komponen Alpine.js untuk Formulir Dinamis (FRM-KELUHAN & formulir API lainnya).
 */
Alpine.data('dynamicAssessmentForm', (config) => ({
    assessmentId: config.assessmentId,
    formId: config.formId,
    sections: Array.isArray(config.sections) ? config.sections : [],
    answers: {},
    initialMultiFilled: {},
    errors: {},
    currentStepIndex: Number(config.initialStep || 0),
    saving: false,
    validating: false,
    lastSavedAt: null,
    saveStatusText: 'Draf siap diisi',
    toast: null,
    patchUrl: config.patchUrl,
    validateUrl: config.validateUrl,
    reviewUrl: config.reviewUrl,
    csrfToken: config.csrfToken,

    init() {
        const initial = config.answers && typeof config.answers === 'object' ? config.answers : {};
        const initialized = {};
        const initialMulti = {};

        // Inisialisasi default yang tepat tanpa memberi nilai "tidak" pada pertanyaan kosong
        this.sections.forEach((sec) => {
            (sec.questions || []).forEach((q) => {
                const qid = q.id;
                const type = this.questionType(q);
                if (Object.prototype.hasOwnProperty.call(initial, qid) && initial[qid] !== null && initial[qid] !== undefined) {
                    initialized[qid] = initial[qid];
                    if (type === 'multi_choice' && Array.isArray(initial[qid]) && initial[qid].length > 0) {
                        initialMulti[qid] = true;
                    }
                } else if (type === 'multi_choice') {
                    initialized[qid] = [];
                } else {
                    initialized[qid] = '';
                }
            });
        });

        this.answers = initialized;
        this.initialMultiFilled = initialMulti;

        if (this.currentStepIndex >= this.visibleSections.length) {
            this.currentStepIndex = 0;
        }
    },

    questionType(q) {
        return String(q.type || q.tipe || 'text').toLowerCase();
    },

    questionOptions(q) {
        return extractQuestionOptions(q);
    },

    optionValue(opt) {
        if (opt && typeof opt === 'object') {
            return opt.value !== undefined ? opt.value : (opt.kode !== undefined ? opt.kode : opt.id);
        }
        return opt;
    },

    optionLabel(opt) {
        if (opt && typeof opt === 'object') {
            return opt.label || opt.teks || String(this.optionValue(opt));
        }
        return String(opt);
    },

    optionDescription(opt) {
        if (opt && typeof opt === 'object') {
            return opt.deskripsi || opt.description || opt.keterangan || '';
        }
        return '';
    },

    isOptionExclusive(opt) {
        return Boolean(opt && typeof opt === 'object' && (opt.exclusive === true || opt.eksklusif === true));
    },

    isSectionVisible(sec) {
        if (!evaluateShowIf(sec.show_if, this.answers)) {
            return false;
        }
        const qs = sec.questions || [];
        if (qs.length === 0) return true;
        return qs.some((q) => evaluateShowIf(q.show_if, this.answers));
    },

    isQuestionVisible(q) {
        return evaluateShowIf(q.show_if, this.answers);
    },

    get visibleSections() {
        return this.sections.filter((sec) => this.isSectionVisible(sec));
    },

    get activeSection() {
        const vis = this.visibleSections;
        if (vis.length === 0) return null;
        const safeIdx = Math.min(Math.max(0, this.currentStepIndex), vis.length - 1);
        return vis[safeIdx];
    },

    get progressPercent() {
        const total = this.visibleSections.length;
        if (total === 0) return 0;
        return Math.round(((Math.min(this.currentStepIndex, total - 1) + 1) / total) * 100);
    },

    isRadioSelected(qid, val) {
        const current = this.answers[qid];
        if (current === '' || current === null || current === undefined) return false;
        return String(current) === String(val);
    },

    selectRadio(qid, val) {
        this.answers[qid] = val;
        this.clearFieldError(qid);
        this.clampStepIndex();
    },

    isMultiSelected(qid, val) {
        const arr = this.answers[qid];
        if (!Array.isArray(arr)) return false;
        return arr.some((item) => String(item) === String(val));
    },

    toggleMultiChoice(q, opt) {
        const qid = q.id;
        const val = this.optionValue(opt);
        const options = this.questionOptions(q);
        const exclusive = this.isOptionExclusive(opt);

        let current = Array.isArray(this.answers[qid]) ? [...this.answers[qid]] : [];
        const exists = current.some((item) => String(item) === String(val));

        if (exists) {
            current = current.filter((item) => String(item) !== String(val));
        } else {
            if (exclusive) {
                current = [val];
            } else {
                const exclusiveValues = options
                    .filter((o) => this.isOptionExclusive(o))
                    .map((o) => String(this.optionValue(o)));
                current = current.filter((item) => !exclusiveValues.includes(String(item)));
                current.push(val);
            }
        }

        this.answers[qid] = current;
        this.clearFieldError(qid);
        this.clampStepIndex();
    },

    clearFieldError(qid) {
        if (this.errors[qid]) {
            const next = { ...this.errors };
            delete next[qid];
            this.errors = next;
        }
    },

    clampStepIndex() {
        const maxIdx = Math.max(0, this.visibleSections.length - 1);
        if (this.currentStepIndex > maxIdx) {
            this.currentStepIndex = maxIdx;
        }
    },

    /**
     * Membangun payload answers bersih:
     * - Hanya mengirim pertanyaan yang sedang tampil (show_if terpenuhi).
     * - Pertanyaan tersembunyi dikirim null atau tidak dikirim sebagai jawaban aktif.
     * - Nilai numerik dikirim sebagai angka sesuai tipe API.
     */
    buildPayloadAnswers() {
        const payload = {};

        this.sections.forEach((sec) => {
            const secVisible = this.isSectionVisible(sec);
            (sec.questions || []).forEach((q) => {
                const qid = q.id;
                const visible = secVisible && this.isQuestionVisible(q);
                if (!visible) {
                    return;
                }

                const type = this.questionType(q);
                const raw = this.answers[qid];

                if (type === 'multi_choice') {
                    if (Array.isArray(raw) && raw.length > 0) {
                        payload[qid] = raw;
                    } else if (this.initialMultiFilled[qid]) {
                        payload[qid] = [];
                    }
                    return;
                }

                if (raw === '' || raw === null || raw === undefined) {
                    return;
                }

                if (type === 'number' || type === 'scale') {
                    const num = Number(raw);
                    payload[qid] = Number.isNaN(num) ? raw : num;
                } else {
                    payload[qid] = raw;
                }
            });
        });

        return payload;
    },

    showToast(type, message) {
        this.toast = { type, message };
        clearTimeout(this._toastTimer);
        this._toastTimer = setTimeout(() => {
            this.toast = null;
        }, 4500);
    },

    async saveDraft(silent = false) {
        this.saving = true;
        this.saveStatusText = 'Menyimpan draf...';

        try {
            const res = await fetch(this.patchUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify({ answers: this.buildPayloadAnswers() }),
            });

            const json = await res.json().catch(() => ({}));

            if (!res.ok || !json.ok) {
                const normalizedErrs = normalizeApiErrors(json.errors || (json.data && json.data.errors));
                if (Object.keys(normalizedErrs).length > 0) {
                    this.errors = { ...this.errors, ...normalizedErrs };
                }
                this.saveStatusText = 'Gagal menyimpan draf';
                this.showToast('error', json.message || `Gagal menyimpan draf (HTTP ${res.status}).`);
                return false;
            }

            this.errors = {};
            const now = new Date();
            this.lastSavedAt = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            this.saveStatusText = `Tersimpan pukul ${this.lastSavedAt}`;

            if (!silent) {
                this.showToast('success', json.message || 'Draf jawaban berhasil disimpan ke API.');
            }
            return true;
        } catch (err) {
            this.saveStatusText = 'Koneksi gagal — belum tersimpan';
            this.showToast('error', 'Koneksi ke server API gagal. Data belum tersimpan, silakan coba lagi.');
            return false;
        } finally {
            this.saving = false;
        }
    },

    async validateCurrentStepWithApi() {
        const section = this.activeSection;
        if (!section) return true;

        this.validating = true;
        try {
            const res = await fetch(this.validateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify({ answers: this.buildPayloadAnswers() }),
            });

            const json = await res.json().catch(() => ({}));
            if (!res.ok && res.status !== 422) {
                this.showToast('error', json.message || 'Validasi API gagal diproses.');
                return false;
            }

            const apiErrors = normalizeApiErrors((json.data && json.data.errors) || json.errors || {});
            const currentSectionIds = (section.questions || [])
                .filter((q) => this.isQuestionVisible(q))
                .map((q) => q.id);

            const stepErrors = {};
            currentSectionIds.forEach((qid) => {
                if (apiErrors[qid]) {
                    stepErrors[qid] = apiErrors[qid];
                }
            });

            this.errors = stepErrors;

            if (Object.keys(stepErrors).length > 0) {
                this.showToast('warning', 'Masih ada kolom wajib pada bagian ini yang perlu dilengkapi.');
                return false;
            }

            return true;
        } catch (err) {
            this.showToast('error', 'Tidak dapat menghubungi endpoint validasi API. Periksa koneksi Anda.');
            return false;
        } finally {
            this.validating = false;
        }
    },

    async nextStep() {
        const saved = await this.saveDraft(true);
        if (!saved) return;

        const stepValid = await this.validateCurrentStepWithApi();
        if (!stepValid) return;

        if (this.currentStepIndex < this.visibleSections.length - 1) {
            this.currentStepIndex++;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            window.location.href = this.reviewUrl;
        }
    },

    prevStep() {
        if (this.currentStepIndex > 0) {
            this.currentStepIndex--;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    },

    async goToStep(index) {
        if (index >= 0 && index < this.visibleSections.length) {
            await this.saveDraft(true);
            this.currentStepIndex = index;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    },
}));

/**
 * Komponen Alpine.js untuk Kuesioner GAD-7 (fitur bonus).
 * Catatan: Tidak menghitung skor/interpretasi klinis di frontend — hasil resmi berasal dari API.
 */
Alpine.data('gad7Form', (config) => ({
    sections: Array.isArray(config.sections) ? config.sections : [],
    answers: {},
    errors: normalizeApiErrors(config.initialErrors || {}),
    agreed: Boolean(config.initialAgreed || false),
    submitting: false,
    validating: false,
    validationStatus: null,
    validateUrl: config.validateUrl,
    csrfToken: config.csrfToken,

    init() {
        const oldAnswers = config.oldAnswers && typeof config.oldAnswers === 'object' ? config.oldAnswers : {};
        const initialized = {};
        this.sections.forEach((sec) => {
            (sec.questions || []).forEach((q) => {
                const val = oldAnswers[q.id];
                initialized[q.id] = val !== undefined && val !== null ? String(val) : '';
            });
        });
        this.answers = initialized;
    },

    isSectionVisible(sec) {
        if (!evaluateShowIf(sec.show_if, this.answers)) return false;
        const qs = sec.questions || [];
        return qs.length === 0 || qs.some((q) => evaluateShowIf(q.show_if, this.answers));
    },

    isQuestionVisible(q) {
        return evaluateShowIf(q.show_if, this.answers);
    },

    questionOptions(q) {
        return extractQuestionOptions(q);
    },

    optionValue(opt) {
        if (opt && typeof opt === 'object') {
            return opt.value !== undefined ? opt.value : (opt.kode !== undefined ? opt.kode : opt.id);
        }
        return opt;
    },

    optionLabel(opt) {
        if (opt && typeof opt === 'object') {
            return opt.label || opt.teks || String(this.optionValue(opt));
        }
        return String(opt);
    },

    get visibleRequiredCount() {
        let total = 0;
        this.sections.forEach((sec) => {
            if (!this.isSectionVisible(sec)) return;
            (sec.questions || []).forEach((q) => {
                if (this.isQuestionVisible(q) && (q.required || q.wajib)) {
                    total++;
                }
            });
        });
        return total;
    },

    get answeredRequiredCount() {
        let count = 0;
        this.sections.forEach((sec) => {
            if (!this.isSectionVisible(sec)) return;
            (sec.questions || []).forEach((q) => {
                if (this.isQuestionVisible(q) && (q.required || q.wajib) && isFilled(this.answers[q.id])) {
                    count++;
                }
            });
        });
        return count;
    },

    get progressPercent() {
        const total = this.visibleRequiredCount;
        if (total === 0) return 100;
        return Math.round((this.answeredRequiredCount / total) * 100);
    },

    clearError(qid) {
        if (this.errors[qid]) {
            const next = { ...this.errors };
            delete next[qid];
            this.errors = next;
        }
        this.validationStatus = null;
    },

    buildPayloadAnswers() {
        const payload = {};
        this.sections.forEach((sec) => {
            if (!this.isSectionVisible(sec)) return;
            (sec.questions || []).forEach((q) => {
                if (!this.isQuestionVisible(q)) return;
                const raw = this.answers[q.id];
                if (raw === '' || raw === null || raw === undefined) return;
                payload[q.id] = /^-?\d+$/.test(String(raw)) ? Number(raw) : raw;
            });
        });
        return payload;
    },

    async validateWithApi() {
        this.validating = true;
        this.validationStatus = null;
        try {
            const res = await fetch(this.validateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify({ answers: this.buildPayloadAnswers() }),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok && res.status !== 422) {
                this.validationStatus = { ok: false, message: json.message || 'Validasi API gagal diproses.' };
                return;
            }
            const apiErrors = normalizeApiErrors((json.data && json.data.errors) || json.errors || {});
            this.errors = apiErrors;
            if (Object.keys(apiErrors).length > 0 || (json.data && json.data.valid === false)) {
                this.validationStatus = { ok: false, message: 'Masih ada pertanyaan wajib GAD-7 yang belum dilengkapi.' };
            } else {
                this.validationStatus = { ok: true, message: 'Seluruh jawaban GAD-7 valid dan siap dikirim ke API.' };
            }
        } catch (err) {
            this.validationStatus = { ok: false, message: 'Gagal menghubungi endpoint validasi API.' };
        } finally {
            this.validating = false;
        }
    },
}));

Alpine.start();
