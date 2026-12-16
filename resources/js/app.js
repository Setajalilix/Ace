import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function acePost(url, { method = 'POST', body = null, form = null, silent = false } = {}) {
    if (!silent) aceSetLoading(1);

    const headers = {
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
        'X-Requested-With': 'XMLHttpRequest',
    };

    let payload = null;
    let verb = method;

    if (form) {
        payload = new FormData(form);
        if (method === 'PUT' || method === 'DELETE') {
            payload.append('_method', method);
            verb = 'POST';
        }
    } else if (body !== null) {
        headers['Content-Type'] = 'application/json';
        payload = JSON.stringify(body);
    }

    try {
        const response = await fetch(url, { method: verb, headers, body: payload });

        if (!response.ok) {
            const error = await response.json().catch(() => ({}));
            const firstFieldError = error.errors ? Object.values(error.errors).flat()[0] : null;
            throw new Error(firstFieldError ?? error.message ?? 'مشکلی پیش آمد');
        }

        return response.json();
    } finally {
        if (!silent) aceSetLoading(-1);
    }
}

function aceToast(message, type = 'success') {
    window.dispatchEvent(new CustomEvent('ace:toast', { detail: { message, type } }));
}

let aceLoadingCount = 0;
let aceLoadingVisibleTimer = null;
const ACE_LOADER_DELAY_MS = 400;
const ACE_LOADER_MAX_MS = 12000;

function aceSetLoading(delta) {
    aceLoadingCount = Math.max(0, aceLoadingCount + delta);
    const active = aceLoadingCount > 0;
    window.dispatchEvent(new CustomEvent('ace:loading', { detail: { active } }));

    if (active) {
        clearTimeout(aceLoadingVisibleTimer);
        aceLoadingVisibleTimer = setTimeout(() => {
            if (aceLoadingCount > 0) {
                window.dispatchEvent(new CustomEvent('ace:loading-visible', { detail: { active: true } }));
            }
        }, ACE_LOADER_DELAY_MS);

        clearTimeout(window._aceLoaderMaxTimer);
        window._aceLoaderMaxTimer = setTimeout(() => {
            if (aceLoadingCount > 0) {
                aceLoadingCount = 0;
                window.dispatchEvent(new CustomEvent('ace:loading', { detail: { active: false } }));
                window.dispatchEvent(new CustomEvent('ace:loading-visible', { detail: { active: false } }));
            }
        }, ACE_LOADER_MAX_MS);
    } else {
        clearTimeout(aceLoadingVisibleTimer);
        clearTimeout(window._aceLoaderMaxTimer);
        window.dispatchEvent(new CustomEvent('ace:loading-visible', { detail: { active: false } }));
    }
}

function aceResetLoading() {
    aceLoadingCount = 0;
    clearTimeout(aceLoadingVisibleTimer);
    clearTimeout(window._aceLoaderMaxTimer);
    window.dispatchEvent(new CustomEvent('ace:loading', { detail: { active: false } }));
    window.dispatchEvent(new CustomEvent('ace:loading-visible', { detail: { active: false } }));
}

window.acePost = acePost;
window.aceToast = aceToast;
window.aceSetLoading = aceSetLoading;
window.aceResetLoading = aceResetLoading;

function aceReload() {
    aceSetLoading(1);
    window.location.reload();
}

function aceBindModalFocusGuard() {
    document.addEventListener('focusin', (e) => {
        const scroll = e.target.closest('.ace-modal-scroll');
        if (!scroll || !e.target.matches('select, input, textarea')) return;

        document.querySelectorAll('.ace-modal-root').forEach((root) => {
            root.scrollTop = 0;
        });

        requestAnimationFrame(() => {
            const target = e.target;
            const scrollRect = scroll.getBoundingClientRect();
            const targetRect = target.getBoundingClientRect();
            const padding = 24;

            if (targetRect.bottom > scrollRect.bottom - padding) {
                scroll.scrollTop += targetRect.bottom - scrollRect.bottom + padding;
            } else if (targetRect.top < scrollRect.top + padding) {
                scroll.scrollTop -= scrollRect.top - targetRect.top + padding;
            }
        });
    }, true);
}

window.aceReload = aceReload;

function loadTimerState(key, fallbackSeconds = 0) {
    try {
        const raw = localStorage.getItem(key);
        if (!raw) {
            return { seconds: fallbackSeconds, running: false };
        }
        const data = JSON.parse(raw);
        let seconds = data.seconds ?? fallbackSeconds;
        if (data.running && data.lastTick) {
            seconds += Math.floor((Date.now() - data.lastTick) / 1000);
        }

        return { seconds, running: Boolean(data.running) };
    } catch {
        return { seconds: fallbackSeconds, running: false };
    }
}

function saveTimerState(key, seconds, running) {
    localStorage.setItem(key, JSON.stringify({ seconds, running, lastTick: Date.now() }));
}

function formatTimer(seconds) {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
    const s = (seconds % 60).toString().padStart(2, '0');

    return h > 0 ? `${h}:${m}:${s}` : `${m}:${s}`;
}

function setChipValue(name, value, form = null) {
    const v = String(value ?? '');
    if (form) {
        form.querySelectorAll(`[data-chip-field="${name}"]`).forEach((wrapper) => {
            const data = Alpine.$data(wrapper);
            if (data && 'selected' in data) {
                data.selected = v;
            }
        });
        return;
    }
    window.dispatchEvent(new CustomEvent('ace:chip-set', { detail: { name, value: v } }));
}

function localToday() {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}

async function fetchJalaliParts(gregorian) {
    if (!gregorian) return null;
    const response = await fetch(`/calendar/date-parts?date=${encodeURIComponent(gregorian)}`, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (!response.ok) return null;
    return response.json();
}

function prepareFormDates(form) {
    form.querySelectorAll('[data-date-field]').forEach((wrapper) => {
        const data = Alpine.$data(wrapper);
        if (data?.prepareSubmit) {
            data.prepareSubmit();
        }
    });
}

function resetFormDates(form) {
    form.querySelectorAll('[data-date-field]').forEach((wrapper) => {
        const data = Alpine.$data(wrapper);
        if (data?.resetFields) {
            data.resetFields();
        }
    });
}

function removeHabitTodayRowById(id) {
    const row = document.querySelector(`.habit-today-row[data-habit-id="${id}"]`);
    if (!row) return;

    row.style.opacity = '0';
    row.style.transform = 'translateX(10px)';
    row.style.maxHeight = `${row.offsetHeight}px`;
    row.style.overflow = 'hidden';
    row.style.transition = 'opacity 0.3s ease, transform 0.3s ease, max-height 0.35s ease, margin 0.35s ease';

    setTimeout(() => {
        row.style.maxHeight = '0';
        row.style.marginBottom = '0';
    }, 50);

    setTimeout(() => {
        row.remove();
        const list = document.querySelector('[data-today-habits]');
        if (list && !list.querySelector('.habit-today-row') && !list.querySelector('.habit-today-empty')) {
            const empty = document.createElement('p');
            empty.className = 'text-sm text-[#A8958B] habit-today-empty';
            empty.textContent = 'عادت موعد‌داری نیست.';
            list.appendChild(empty);
        }
    }, 380);
}

function notifyHabitDone(id) {
    window.dispatchEvent(new CustomEvent('ace:habit-done', { detail: { id } }));
}

Alpine.data('dateInput', (prefix) => ({
    tab: 'jalali',
    prefix,

    async setGregorian(value) {
        if (!value) return;
        if (this.$refs.gregorian) {
            this.$refs.gregorian.value = value;
        }
        const parts = await fetchJalaliParts(value);
        if (!parts) return;
        if (this.$refs.jDay) this.$refs.jDay.value = String(parts.day);
        if (this.$refs.jMonth) this.$refs.jMonth.value = String(parts.month);
        if (this.$refs.jYear) this.$refs.jYear.value = String(parts.year);
        if (this.$refs.jHidden) this.$refs.jHidden.value = parts.jalali;
    },

    prepareSubmit() {
        const g = this.$refs.gregorian;
        const d = this.$refs.jDay;
        const m = this.$refs.jMonth;
        const y = this.$refs.jYear;
        const h = this.$refs.jHidden;

        if (this.tab === 'jalali') {
            if (d?.value && m?.value && y?.value && h) {
                h.value = `${y.value}/${m.value}/${d.value}`;
            }
            if (g) g.disabled = true;
        } else {
            if (h) h.value = '';
            [d, m, y].forEach((el) => { if (el) el.disabled = true; });
        }
    },

    resetFields() {
        const g = this.$refs.gregorian;
        const d = this.$refs.jDay;
        const m = this.$refs.jMonth;
        const y = this.$refs.jYear;
        if (g) g.disabled = false;
        [d, m, y].forEach((el) => { if (el) el.disabled = false; });
    },
}));

function fillHabitForm(form, habit) {
    if (!form || !habit) return;
    const set = (name, value) => {
        const el = form.elements.namedItem(name);
        if (el && 'value' in el) el.value = value ?? '';
    };
    set('title', habit.title);
    set('type', habit.type);
    set('color', habit.color ?? '#7BAE7F');
    set('repeat_every', habit.repeat_every ?? 1);
    set('target_minutes', habit.target_minutes ?? 5);
    set('target_count', habit.target_count ?? 5);
    set('daily_increment', habit.daily_increment ?? 0);
    setChipValue('life_area_id', habit.life_area_id ?? '', form);
    window.dispatchEvent(new CustomEvent('ace:habit-fill', { detail: habit }));
    window.dispatchEvent(new CustomEvent('ace:date-set', {
        detail: { name: 'start_date', value: habit.start_date ?? localToday() },
    }));
}

function fillGoalForm(form, goal) {
    if (!form || !goal) return;
    const set = (name, value) => {
        const el = form.elements.namedItem(name);
        if (el && 'value' in el) el.value = value ?? '';
    };
    set('title', goal.title);
    set('why', goal.why ?? '');
    set('success_criteria', goal.success_criteria ?? '');
    set('type', goal.type ?? 'annual');
    set('progress', goal.progress ?? 0);
    setChipValue('life_area_id', goal.life_area_id ?? '', form);
    window.dispatchEvent(new CustomEvent('ace:date-set', {
        detail: { name: 'target_date', value: goal.target_date ?? '' },
    }));
}

function fillEventForm(form, event) {
    if (!form || !event) return;
    const set = (name, value) => {
        const el = form.elements.namedItem(name);
        if (el && 'value' in el) el.value = value ?? '';
    };
    set('title', event.title);
    set('location', event.location ?? '');
    set('start_time', event.start_time ?? '');
    set('end_time', event.end_time ?? '');
    setChipValue('life_area_id', event.life_area_id ?? '', form);
    setChipValue('status', event.status ?? 'scheduled', form);
    window.dispatchEvent(new CustomEvent('ace:date-set', {
        detail: { name: 'start_date', value: event.start_date ?? localToday() },
    }));
    if (event.end_date) {
        window.dispatchEvent(new CustomEvent('ace:date-set', {
            detail: { name: 'end_date', value: event.end_date },
        }));
    }
    window.dispatchEvent(new CustomEvent('ace:event-fill', { detail: event }));
}

function fillTaskForm(form, task) {
    if (!form || !task) return;

    const set = (name, value) => {
        const el = form.elements.namedItem(name);
        if (el && 'value' in el) {
            el.value = value ?? '';
        }
    };

    set('title', task.title);
    set('description', task.description ?? '');
    set('priority', task.priority);
    set('status', task.status ?? 'pending');
    set('life_area_id', task.life_area_id ?? '');
    set('goal_id', task.goal_id ?? '');
    set('estimated_minutes', task.estimated_minutes ?? 30);
    set('scheduled_time', task.scheduled_time ?? '');

    setChipValue('priority', task.priority, form);
    setChipValue('life_area_id', task.life_area_id ?? '', form);
    setChipValue('goal_id', task.goal_id ?? '', form);
    setChipValue('status', task.status ?? 'pending', form);

    window.dispatchEvent(new CustomEvent('ace:date-set', {
        detail: { name: 'due_date', value: task.due_date ?? '' },
    }));
}

Alpine.data('appShell', () => ({
    open: false,
    taskOpen: false,
    taskEditId: null,
    taskSaving: false,
    taskDeleting: false,
    captureSaving: false,
    habitOpen: false,
    habitEditId: null,
    habitSaving: false,
    goalOpen: false,
    goalEditId: null,
    goalSaving: false,
    goalDeleting: false,
    eventOpen: false,
    eventEditId: null,
    eventSaving: false,
    eventDeleting: false,
    fabMenu: false,
    body: '',
    toasts: [],
    mobileMoreOpen: false,
    loading: false,
    loadingVisible: false,

    get anyModalOpen() {
        return this.open || this.taskOpen || this.habitOpen || this.goalOpen || this.eventOpen;
    },

    get fabVisible() {
        return !this.mobileMoreOpen
            && !this.open
            && !this.taskOpen
            && !this.habitOpen
            && !this.goalOpen
            && !this.eventOpen;
    },

    init() {
        aceBindModalFocusGuard();

        window.addEventListener('pageshow', () => aceResetLoading());
        window.addEventListener('ace:loading', (e) => { this.loading = e.detail.active; });
        window.addEventListener('ace:loading-visible', (e) => { this.loadingVisible = e.detail.active; });
        window.addEventListener('ace:toast', (e) => this.pushToast(e.detail.message, e.detail.type));
        window.addEventListener('ace:open-task-edit', (e) => this.openTaskEdit(e.detail));
        window.addEventListener('ace:open-task-create', (e) => this.openTaskCreate(e.detail?.dueDate ?? null));
        window.addEventListener('ace:open-habit-edit', (e) => this.openHabitEdit(e.detail));
        window.addEventListener('ace:open-habit-create', () => this.openHabitCreate());
        window.addEventListener('ace:open-goal-edit', (e) => this.openGoalEdit(e.detail));
        window.addEventListener('ace:open-goal-create', () => this.openGoalCreate());
        window.addEventListener('ace:open-event-edit', (e) => this.openEventEdit(e.detail));
        window.addEventListener('ace:open-event-create', (e) => this.openEventCreate(e.detail?.startDate ?? null));
        window.addEventListener('ace:habit-done', (e) => removeHabitTodayRowById(e.detail.id));
        window.addEventListener('ace:delete-habit', (e) => this.deleteHabit(e.detail.id));

        this.$watch('anyModalOpen', (open) => {
            document.documentElement.classList.toggle('ace-scroll-locked', open);
        });

        this.$watch('mobileMoreOpen', (open) => {
            if (open) document.documentElement.classList.add('ace-scroll-locked');
            else if (!this.anyModalOpen) document.documentElement.classList.remove('ace-scroll-locked');
        });
    },

    pushToast(message, type = 'success') {
        const id = Date.now() + Math.random();
        this.toasts.push({ id, message, type });
        setTimeout(() => {
            this.toasts = this.toasts.filter((t) => t.id !== id);
        }, 3200);
    },

    requestCloseCapture() {
        this.open = false;
        this.body = '';
    },

    openCapture() {
        this.body = '';
        this.open = true;
    },

    requestCloseTask() {
        this.taskOpen = false;
        this.taskEditId = null;
    },

    requestCloseHabit() {
        this.habitOpen = false;
        this.habitEditId = null;
    },

    requestCloseGoal() {
        this.goalOpen = false;
        this.goalEditId = null;
    },

    requestCloseEvent() {
        this.eventOpen = false;
        this.eventEditId = null;
    },

    openTaskCreate(dueDate = null) {
        this.taskEditId = null;
        this.taskOpen = true;
        this.$nextTick(() => {
            const form = this.$refs.taskForm;
            form?.reset();
            setChipValue('priority', '2', form);
            setChipValue('life_area_id', '', form);
            setChipValue('goal_id', '', form);
            window.dispatchEvent(new CustomEvent('ace:date-set', {
                detail: { name: 'due_date', value: dueDate || localToday() },
            }));
        });
    },

    openTaskEdit(task) {
        this.taskEditId = task.id;
        this.taskOpen = true;
        this.$nextTick(() => fillTaskForm(this.$refs.taskForm, task));
    },

    openHabitCreate() {
        this.habitEditId = null;
        this.habitOpen = true;
        this.$nextTick(() => {
            const form = this.$refs.habitForm;
            form?.reset();
            setChipValue('life_area_id', '', form);
            window.dispatchEvent(new CustomEvent('ace:habit-fill', { detail: { type: 'checkbox' } }));
            window.dispatchEvent(new CustomEvent('ace:date-set', {
                detail: { name: 'start_date', value: localToday() },
            }));
        });
    },

    openHabitEdit(habit) {
        this.habitEditId = habit.id;
        this.habitOpen = true;
        this.$nextTick(() => fillHabitForm(this.$refs.habitForm, habit));
    },

    openGoalCreate() {
        this.goalEditId = null;
        this.goalOpen = true;
        this.$nextTick(() => {
            const form = this.$refs.goalForm;
            form?.reset();
            setChipValue('life_area_id', '', form);
        });
    },

    openGoalEdit(goal) {
        this.goalEditId = goal.id;
        this.goalOpen = true;
        this.$nextTick(() => fillGoalForm(this.$refs.goalForm, goal));
    },

    openEventCreate(startDate = null) {
        const dateValue = startDate || localToday();
        this.eventEditId = null;
        this.eventOpen = true;
        this.$nextTick(() => {
            const form = this.$refs.eventForm;
            form?.reset();
            setChipValue('life_area_id', '', form);
            setChipValue('status', 'scheduled', form);
            window.dispatchEvent(new CustomEvent('ace:event-fill', { detail: { recurrence: 'none' } }));
            window.dispatchEvent(new CustomEvent('ace:date-set', {
                detail: { name: 'start_date', value: dateValue },
            }));
            window.dispatchEvent(new CustomEvent('ace:date-set', {
                detail: { name: 'end_date', value: dateValue },
            }));
        });
    },

    openEventEdit(event) {
        this.eventEditId = event.id;
        this.eventOpen = true;
        this.$nextTick(() => fillEventForm(this.$refs.eventForm, event));
    },

    async submitCapture() {
        if (!this.body.trim() || this.captureSaving) return;
        this.captureSaving = true;
        try {
            await acePost('/inbox/quick', { body: { body: this.body } });
            this.body = '';
            this.open = false;
            this.fabMenu = false;
            aceToast('در صندوق ورودی ثبت شد');
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.captureSaving = false;
        }
    },

    async submitTask(event) {
        event.preventDefault();
        this.taskSaving = true;
        const form = event.target;
        prepareFormDates(form);
        const url = this.taskEditId ? `/tasks/${this.taskEditId}` : '/tasks';
        const method = this.taskEditId ? 'PUT' : 'POST';

        try {
            const data = await acePost(url, { method, form });
            this.taskOpen = false;
            this.taskEditId = null;
            aceToast(data.message ?? (method === 'PUT' ? 'وظیفه به‌روزرسانی شد' : 'وظیفه ایجاد شد'));
            window.dispatchEvent(new CustomEvent('ace:task-saved', { detail: data.task ?? null }));
            if (!document.querySelector('[data-kanban-board]')) {
                aceReload();
            }
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            resetFormDates(form);
            this.taskSaving = false;
        }
    },

    async submitHabit(event) {
        event.preventDefault();
        this.habitSaving = true;
        const form = event.target;
        prepareFormDates(form);
        const url = this.habitEditId ? `/habits/${this.habitEditId}` : '/habits';
        const method = this.habitEditId ? 'PUT' : 'POST';

        try {
            const data = await acePost(url, { method, form });
            this.habitOpen = false;
            this.habitEditId = null;
            aceToast(data.message ?? 'عادت ذخیره شد');
            aceReload();
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            resetFormDates(form);
            this.habitSaving = false;
        }
    },

    async deleteTask(id = null) {
        const targetId = id ?? this.taskEditId;
        if (!targetId || this.taskDeleting) return;
        if (!confirm('این وظیفه برای همیشه حذف شود؟')) return;

        this.taskDeleting = true;
        try {
            await acePost(`/tasks/${targetId}`, { method: 'DELETE' });
            this.taskOpen = false;
            this.taskEditId = null;
            aceToast('وظیفه حذف شد');
            window.dispatchEvent(new CustomEvent('ace:task-deleted', { detail: { id: targetId } }));
            if (!document.querySelector('[data-kanban-board]')) {
                aceReload();
            }
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.taskDeleting = false;
        }
    },

    async deleteHabit(id = null) {
        const targetId = id ?? this.habitEditId;
        if (!targetId) return;
        if (!confirm('این عادت برای همیشه حذف شود؟ تمام تاریخچه از بین می‌رود.')) return;

        try {
            await acePost(`/habits/${targetId}`, { method: 'DELETE' });
            this.habitOpen = false;
            this.habitEditId = null;
            aceToast('عادت حذف شد');
            if (window.location.pathname.match(/\/habits\/\d+/)) {
                aceSetLoading(1);
                window.location.href = '/habits';
            } else {
                aceReload();
            }
        } catch (err) {
            aceToast(err.message, 'error');
        }
    },

    async submitGoal(event) {
        event.preventDefault();
        this.goalSaving = true;
        const form = event.target;
        prepareFormDates(form);
        const url = this.goalEditId ? `/goals/${this.goalEditId}` : '/goals';
        const method = this.goalEditId ? 'PUT' : 'POST';

        try {
            const data = await acePost(url, { method, form });
            this.goalOpen = false;
            this.goalEditId = null;
            aceToast(data.message ?? 'هدف ذخیره شد');
            aceReload();
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            resetFormDates(form);
            this.goalSaving = false;
        }
    },

    async deleteGoal(id = null) {
        const targetId = id ?? this.goalEditId;
        if (!targetId || this.goalDeleting) return;
        if (!confirm('این هدف برای همیشه حذف شود؟')) return;

        this.goalDeleting = true;
        try {
            await acePost(`/goals/${targetId}`, { method: 'DELETE' });
            this.goalOpen = false;
            this.goalEditId = null;
            aceToast('هدف حذف شد');
            aceReload();
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.goalDeleting = false;
        }
    },

    async submitEvent(event) {
        event.preventDefault();
        this.eventSaving = true;
        const form = event.target;
        prepareFormDates(form);
        const url = this.eventEditId ? `/events/${this.eventEditId}` : '/events';
        const method = this.eventEditId ? 'PUT' : 'POST';

        try {
            const data = await acePost(url, { method, form });
            this.eventOpen = false;
            this.eventEditId = null;
            aceToast(data.message ?? 'رویداد ذخیره شد');
            aceReload();
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            resetFormDates(form);
            this.eventSaving = false;
        }
    },

    async deleteEvent(id = null) {
        const targetId = id ?? this.eventEditId;
        if (!targetId || this.eventDeleting) return;
        if (!confirm('این رویداد برای همیشه حذف شود؟')) return;

        this.eventDeleting = true;
        try {
            await acePost(`/events/${targetId}`, { method: 'DELETE' });
            this.eventOpen = false;
            this.eventEditId = null;
            aceToast('رویداد حذف شد');
            aceReload();
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.eventDeleting = false;
        }
    },
}));

Alpine.data('taskRow', (task) => ({
    task,
    removing: false,
    completing: false,
    completed: task.completed ?? false,
    showBlock: false,

    async complete() {
        if (this.completed || this.completing) return;
        this.completing = true;
        try {
            await acePost(`/tasks/${this.task.id}/complete`, {});
            this.completed = true;
            aceToast('عالی — وظیفه انجام شد!');
            window.dispatchEvent(new CustomEvent('ace:task-completed', { detail: { id: this.task.id } }));
            setTimeout(() => {
                this.removing = true;
                setTimeout(() => this.$el.remove(), 350);
            }, 400);
        } catch (err) {
            aceToast(err.message, 'error');
            this.completing = false;
        }
    },

    async start() {
        try {
            await acePost(`/tasks/${this.task.id}/start`, {});
            aceToast('وظیفه شروع شد');
            window.dispatchEvent(new CustomEvent('ace:task-started', { detail: { id: this.task.id } }));
        } catch (err) {
            aceToast(err.message, 'error');
        }
    },

    openEdit() {
        window.dispatchEvent(new CustomEvent('ace:open-task-edit', { detail: this.task }));
    },
}));

Alpine.data('habitInteract', (config) => ({
    ...config,
    completing: false,
    saving: false,

    async toggleCheckbox() {
        if (this.completing) return;
        this.completing = true;
        try {
            const data = await acePost(`/habits/${this.id}/toggle`, {});
            this.completed = data.completed;
            aceToast(data.completed ? 'عادت انجام شد!' : 'علامت عادت برداشته شد');
            if (data.completed) {
                notifyHabitDone(this.id);
            }
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.completing = false;
        }
    },

    async incrementCounter() {
        try {
            const data = await acePost(`/habits/${this.id}/counter/increment`, {});
            this.count = data.count;
            this.completed = data.completed;
            this.pct = data.pct;
            if (data.completed) {
                aceToast('به هدف رسیدی!');
                notifyHabitDone(this.id);
            }
        } catch (err) {
            aceToast(err.message, 'error');
        }
    },

    async setCounter(event) {
        event.preventDefault();
        if (this.saving) return;
        this.saving = true;
        const form = event.target;
        try {
            const data = await acePost(`/habits/${this.id}/counter`, { form });
            this.count = data.count;
            this.completed = data.completed;
            this.pct = data.pct;
            aceToast(data.completed ? 'به هدف رسیدی!' : 'شمارش ذخیره شد');
            if (data.completed) {
                notifyHabitDone(this.id);
            }
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.saving = false;
        }
    },
}));

Alpine.data('focusTimer', (initialSeconds = 0, storageKey = 'ace_focus_timer') => ({
    seconds: 0,
    running: false,
    interval: null,
    storageKey,
    init() {
        const state = loadTimerState(this.storageKey, initialSeconds);
        this.seconds = state.seconds;
        if (state.running) {
            this.startInterval(false);
        }
    },
    get formatted() {
        return formatTimer(this.seconds);
    },
    get ringPct() {
        const cycle = 25 * 60;
        return ((this.seconds % cycle) / cycle) * 100;
    },
    startInterval(persistRunning = true) {
        this.running = true;
        if (persistRunning) {
            saveTimerState(this.storageKey, this.seconds, true);
        }
        this.interval = setInterval(() => {
            this.seconds++;
            saveTimerState(this.storageKey, this.seconds, true);
        }, 1000);
    },
    toggle() {
        if (this.running) {
            clearInterval(this.interval);
            this.running = false;
            saveTimerState(this.storageKey, this.seconds, false);
        } else {
            this.startInterval();
        }
    },
    reset() {
        clearInterval(this.interval);
        this.running = false;
        this.seconds = 0;
        localStorage.removeItem(this.storageKey);
    },
}));

Alpine.data('habitTimer', (habitId, initialMinutes = 0) => ({
    seconds: 0,
    running: false,
    interval: null,
    storageKey: `ace_habit_timer_${habitId}`,
    loggedMinutes: initialMinutes,
    targetMinutes: 0,
    saving: false,
    completedFlag: false,
    init() {
        const state = loadTimerState(this.storageKey, initialMinutes * 60);
        this.seconds = state.seconds;
        if (state.running) {
            this.startInterval(false);
        }
    },
    get formatted() {
        return formatTimer(this.seconds);
    },
    get displayTime() {
        const total = this.loggedMinutes * 60 + this.seconds;
        return formatTimer(total);
    },
    get loggedDisplay() {
        const total = this.loggedMinutes * 60 + this.seconds;
        const m = Math.floor(total / 60);
        const s = total % 60;
        if (m === 0) return `${s}s`;
        if (s === 0) return `${m} min`;
        return `${m}m ${s}s`;
    },
    get pct() {
        if (!this.targetMinutes) return 0;
        const totalSeconds = this.loggedMinutes * 60 + this.seconds;
        return Math.min(100, (totalSeconds / (this.targetMinutes * 60)) * 100);
    },
    startInterval(persistRunning = true) {
        this.running = true;
        if (persistRunning) {
            saveTimerState(this.storageKey, this.seconds, true);
        }
        this.interval = setInterval(() => {
            this.seconds++;
            saveTimerState(this.storageKey, this.seconds, true);
            if (this.seconds > 0 && this.seconds % 60 === 0) {
                this.persistProgress(true);
            }
            if (this.pct >= 100 && !this.completedFlag) {
                this.completedFlag = true;
                clearInterval(this.interval);
                this.running = false;
                this.persistProgress(false);
            }
        }, 1000);
    },
    toggle() {
        if (this.running) {
            clearInterval(this.interval);
            this.running = false;
            saveTimerState(this.storageKey, this.seconds, false);
            this.persistProgress(true);
        } else {
            this.startInterval();
        }
    },
    async persistProgress(silent = false) {
        const addedMinutes = Math.floor(this.seconds / 60);
        if (addedMinutes < 1) return;
        if (this.saving) return;
        this.saving = true;
        const minutes = this.loggedMinutes + addedMinutes;
        try {
            const data = await acePost(`/habits/${habitId}/timer`, { body: { spent_minutes: minutes } });
            this.loggedMinutes = data.spent_minutes ?? minutes;
            this.seconds = this.seconds % 60;
            saveTimerState(this.storageKey, this.seconds, this.running);
            if (!silent) {
                aceToast(data.completed ? 'هدف عادت تکمیل شد!' : 'پیشرفت ذخیره شد');
            } else if (data.completed) {
                aceToast('هدف عادت تکمیل شد!');
            }
            if (data.completed) {
                notifyHabitDone(habitId);
            }
        } catch (err) {
            if (!silent) aceToast(err.message, 'error');
        } finally {
            this.saving = false;
        }
    },
}));

Alpine.data('journalForm', (type, date) => ({
    type,
    date,
    saving: false,
    saved: false,

    async submit(event) {
        event.preventDefault();
        if (this.saving) return;
        this.saving = true;
        try {
            await acePost('/journal', { form: event.target });
            this.saved = true;
            aceToast('ژورنال ذخیره شد');
            setTimeout(() => { this.saved = false; }, 2000);
        } catch (err) {
            aceToast(err.message, 'error');
        } finally {
            this.saving = false;
        }
    },
}));

Alpine.start();

document.addEventListener('submit', (event) => {
    if (event.target?.querySelector?.('[data-date-field]')) {
        prepareFormDates(event.target);
    }
}, true);
