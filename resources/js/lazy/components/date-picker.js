// LazyUI Date Picker Manager (Single, Range & Multiple Modes, Month/Year Switcher, Presets & ISO Sync)
import { animate, LazyBaseComponent, LazyUI, prefersReducedMotion } from '../core/index.js';

let activePicker = null;

function pad2(n) {
    return String(n).padStart(2, '0');
}

function toIso(date) {
    return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}`;
}

function parseIso(iso) {
    if (typeof iso !== 'string') return null;
    const m = iso.trim().match(/^(\d{4})-(\d{2})-(\d{2})$/);
    if (!m) return null;
    const d = new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3]));
    if (d.getFullYear() !== Number(m[1]) || d.getMonth() !== Number(m[2]) - 1 || d.getDate() !== Number(m[3])) {
        return null;
    }
    return d;
}

function addDays(date, days) {
    const d = new Date(date.getFullYear(), date.getMonth(), date.getDate() + days);
    return d;
}

function formatDisplay(iso, locale = 'en-US') {
    const d = parseIso(iso);
    if (!d) return iso;
    try {
        return new Intl.DateTimeFormat(locale, { day: '2-digit', month: 'short', year: 'numeric' }).format(d);
    } catch {
        return iso;
    }
}

function parseJsonScript(root, selector) {
    const script = root.querySelector(selector);
    if (!script) return [];
    try {
        const parsed = JSON.parse(script.textContent || '[]');
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

class DatePickerComponent extends LazyBaseComponent {
    static DATA_KEY = 'lazy.datepicker';

    constructor(element) {
        super(element);
        this.isOpen = false;
        this.animControl = null;
        this.viewMode = 'days'; // 'days' | 'months' | 'years'
        this.hoverIso = null;
        this.repositionBound = () => this.positionPanel();

        this.trigger = element.querySelector('[data-lazy-datepicker-trigger]');
        this.panel = element.querySelector('[data-lazy-datepicker-panel]');
        this.display = element.querySelector('[data-lazy-datepicker-display]');
        this.inputsContainer = element.querySelector('[data-lazy-datepicker-inputs]');
        this.clearBtn = element.querySelector('[data-lazy-datepicker-clear]');

        this.mode = element.dataset.mode || 'single';
        this.locale = element.dataset.locale || 'en-US';
        this.placeholder = element.dataset.placeholder || 'Select date...';
        this.minIso = element.dataset.min || null;
        this.maxIso = element.dataset.max || null;
        this.disableWeekends = element.hasAttribute('data-disable-weekends');
        this.hasPresets = element.hasAttribute('data-presets');
        this.clearable = element.hasAttribute('data-clearable');
        this.name = element.dataset.name || null;

        this.disabledSet = new Set(parseJsonScript(element, '[data-lazy-datepicker-disabled]').map(String));
        this.selectedDates = parseJsonScript(element, '[data-lazy-datepicker-value]').filter((d) => parseIso(d));

        const anchorDate = parseIso(this.selectedDates[0]) || new Date();
        this.viewYear = anchorDate.getFullYear();
        this.viewMonth = anchorDate.getMonth();

        this.syncDisplay();
        this.panel?.addEventListener('click', (e) => e.stopPropagation());
    }

    isDateDisabled(iso) {
        if (this.minIso && iso < this.minIso) return true;
        if (this.maxIso && iso > this.maxIso) return true;
        if (this.disabledSet.has(iso)) return true;
        if (this.disableWeekends) {
            const d = parseIso(iso);
            if (d && (d.getDay() === 0 || d.getDay() === 6)) return true;
        }
        return false;
    }

    syncDisplay() {
        if (!this.display) return;
        let text = '';

        if (this.mode === 'range') {
            if (this.selectedDates.length >= 2) {
                text = `${formatDisplay(this.selectedDates[0], this.locale)} – ${formatDisplay(this.selectedDates[1], this.locale)}`;
            } else if (this.selectedDates.length === 1) {
                text = `${formatDisplay(this.selectedDates[0], this.locale)} – ...`;
            }
        } else if (this.mode === 'multiple') {
            if (this.selectedDates.length === 1) {
                text = formatDisplay(this.selectedDates[0], this.locale);
            } else if (this.selectedDates.length > 1) {
                text = `${this.selectedDates.length} dates selected`;
            }
        } else if (this.selectedDates.length === 1) {
            text = formatDisplay(this.selectedDates[0], this.locale);
        }

        const hasValue = text !== '';
        this.display.textContent = hasValue ? text : this.placeholder;
        this.display.classList.toggle('text-primary', hasValue);
        this.display.classList.toggle('text-muted', !hasValue);

        if (this.clearBtn) {
            this.clearBtn.classList.toggle('hidden', !hasValue);
            this.clearBtn.classList.toggle('inline-flex', hasValue);
        }
    }

    syncHiddenInputs(dispatchEvents = true) {
        if (!this.inputsContainer) return;

        if (this.mode === 'range') {
            const startInput = this.inputsContainer.querySelector(`input[name="${this.name ? `${this.name}[start]` : ''}"]`) || this.inputsContainer.children[0];
            const endInput = this.inputsContainer.querySelector(`input[name="${this.name ? `${this.name}[end]` : ''}"]`) || this.inputsContainer.children[1];
            if (startInput) startInput.value = this.selectedDates[0] ?? '';
            if (endInput) endInput.value = this.selectedDates[1] ?? '';
            if (dispatchEvents) {
                this.element.dispatchEvent(new Event('change', { bubbles: true }));
            }
        } else if (this.mode === 'multiple') {
            this.inputsContainer.innerHTML = '';
            this.selectedDates.forEach((iso) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                if (this.name) input.name = `${this.name}[]`;
                input.value = iso;
                this.inputsContainer.appendChild(input);
            });
            if (dispatchEvents) {
                this.element.dispatchEvent(new Event('change', { bubbles: true }));
            }
        } else {
            let input = this.inputsContainer.querySelector('input[type="hidden"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                if (this.name) input.name = this.name;
                this.inputsContainer.appendChild(input);
            }
            const nextVal = this.selectedDates[0] ?? '';
            if (input.value !== nextVal) {
                input.value = nextVal;
                if (dispatchEvents) {
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }

        if (dispatchEvents) {
            this.emit('lazy-datepicker-change', {
                mode: this.mode,
                value: this.getValue(),
            });
        }
    }

    getValue() {
        if (this.mode === 'range') {
            return {
                start: this.selectedDates[0] ?? null,
                end: this.selectedDates[1] ?? null,
            };
        }
        if (this.mode === 'multiple') {
            return [...this.selectedDates];
        }
        return this.selectedDates[0] ?? null;
    }

    setValue(val) {
        if (this.mode === 'range') {
            const start = val?.start ?? (Array.isArray(val) ? val[0] : null);
            const end = val?.end ?? (Array.isArray(val) ? val[1] : null);
            this.selectedDates = [start, end].filter((d) => parseIso(d)).sort();
        } else if (this.mode === 'multiple') {
            const arr = Array.isArray(val) ? val : val ? [val] : [];
            this.selectedDates = [...new Set(arr.filter((d) => parseIso(d)))].sort();
        } else {
            this.selectedDates = parseIso(val) ? [val] : [];
        }

        const anchor = parseIso(this.selectedDates[0]);
        if (anchor) {
            this.viewYear = anchor.getFullYear();
            this.viewMonth = anchor.getMonth();
        }
        this.syncDisplay();
        this.syncHiddenInputs(true);
        if (this.isOpen) this.renderCalendar();
    }

    clear() {
        this.selectedDates = [];
        this.hoverIso = null;
        this.syncDisplay();
        this.syncHiddenInputs(true);
        if (this.isOpen) this.renderCalendar();
    }

    selectDate(iso) {
        if (this.isDateDisabled(iso)) return;

        if (this.mode === 'range') {
            if (this.selectedDates.length !== 1) {
                this.selectedDates = [iso];
                this.hoverIso = null;
                this.syncDisplay();
                this.syncHiddenInputs(true);
                this.renderCalendar();
            } else {
                const pair = [this.selectedDates[0], iso].sort();
                this.selectedDates = pair;
                this.hoverIso = null;
                this.syncDisplay();
                this.syncHiddenInputs(true);
                this.renderCalendar();
            }
        } else if (this.mode === 'multiple') {
            const idx = this.selectedDates.indexOf(iso);
            if (idx !== -1) {
                this.selectedDates.splice(idx, 1);
            } else {
                this.selectedDates.push(iso);
                this.selectedDates.sort();
            }
            this.syncDisplay();
            this.syncHiddenInputs(true);
            this.renderCalendar();
        } else {
            this.selectedDates = [iso];
            this.syncDisplay();
            this.syncHiddenInputs(true);
            this.close();
            this.trigger?.focus();
        }
    }

    applyPreset(key) {
        const today = new Date();
        const todayIso = toIso(today);

        if (this.mode === 'range') {
            let start = today;
            let end = today;
            if (key === 'yesterday') {
                start = addDays(today, -1);
                end = start;
            } else if (key === 'last7') {
                start = addDays(today, -6);
            } else if (key === 'last30') {
                start = addDays(today, -29);
            } else if (key === 'thisMonth') {
                start = new Date(today.getFullYear(), today.getMonth(), 1);
                end = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            }
            this.selectedDates = [toIso(start), toIso(end)];
            this.viewYear = start.getFullYear();
            this.viewMonth = start.getMonth();
            this.syncDisplay();
            this.syncHiddenInputs(true);
            this.renderCalendar();
        } else {
            if (!this.isDateDisabled(todayIso)) {
                this.selectDate(todayIso);
            }
        }
    }

    getMonthLabel(year, month) {
        try {
            return new Intl.DateTimeFormat(this.locale, { month: 'long', year: 'numeric' }).format(new Date(year, month, 1));
        } catch {
            return `${year}-${pad2(month + 1)}`;
        }
    }

    getWeekdayLabels() {
        const base = new Date(2024, 0, 7); // Sunday
        const labels = [];
        for (let i = 0; i < 7; i++) {
            const d = addDays(base, i);
            try {
                labels.push(new Intl.DateTimeFormat(this.locale, { weekday: 'short' }).format(d).slice(0, 2));
            } catch {
                labels.push(['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'][i]);
            }
        }
        return labels;
    }

    renderCalendar() {
        if (!this.panel) return;
        this.panel.innerHTML = '';

        const outer = document.createElement('div');
        outer.className = 'flex flex-col sm:flex-row';

        if (this.hasPresets) {
            outer.appendChild(this.buildPresetsSidebar());
        }

        const calWrap = document.createElement('div');
        calWrap.className = 'w-72 p-3';

        // Header
        const header = document.createElement('div');
        header.className = 'mb-2.5 flex items-center justify-between gap-1';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.setAttribute('aria-label', 'Previous');
        prevBtn.className = 'inline-flex size-7 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary';
        prevBtn.innerHTML = '<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
        prevBtn.addEventListener('click', () => {
            if (this.viewMode === 'years') {
                this.viewYear -= 12;
            } else if (this.viewMode === 'months') {
                this.viewYear -= 1;
            } else {
                const d = new Date(this.viewYear, this.viewMonth - 1, 1);
                this.viewYear = d.getFullYear();
                this.viewMonth = d.getMonth();
            }
            this.renderCalendar();
        });

        const titleBtn = document.createElement('button');
        titleBtn.type = 'button';
        titleBtn.className = 'rounded-lg px-2.5 py-1 text-xs font-medium text-primary transition-colors hover:bg-elevated';
        if (this.viewMode === 'years') {
            const startY = Math.floor(this.viewYear / 12) * 12;
            titleBtn.textContent = `${startY} – ${startY + 11}`;
        } else if (this.viewMode === 'months') {
            titleBtn.textContent = String(this.viewYear);
        } else {
            titleBtn.textContent = this.getMonthLabel(this.viewYear, this.viewMonth);
        }
        titleBtn.addEventListener('click', () => {
            this.viewMode = this.viewMode === 'days' ? 'months' : this.viewMode === 'months' ? 'years' : 'days';
            this.renderCalendar();
        });

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.setAttribute('aria-label', 'Next');
        nextBtn.className = 'inline-flex size-7 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary';
        nextBtn.innerHTML = '<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';
        nextBtn.addEventListener('click', () => {
            if (this.viewMode === 'years') {
                this.viewYear += 12;
            } else if (this.viewMode === 'months') {
                this.viewYear += 1;
            } else {
                const d = new Date(this.viewYear, this.viewMonth + 1, 1);
                this.viewYear = d.getFullYear();
                this.viewMonth = d.getMonth();
            }
            this.renderCalendar();
        });

        header.appendChild(prevBtn);
        header.appendChild(titleBtn);
        header.appendChild(nextBtn);
        calWrap.appendChild(header);

        if (this.viewMode === 'months') {
            calWrap.appendChild(this.buildMonthsGrid());
        } else if (this.viewMode === 'years') {
            calWrap.appendChild(this.buildYearsGrid());
        } else {
            calWrap.appendChild(this.buildDaysGrid());
        }

        // Footer with Today button
        const footer = document.createElement('div');
        footer.className = 'mt-2.5 flex items-center justify-between border-t border-subtle/60 pt-2';

        const todayBtn = document.createElement('button');
        todayBtn.type = 'button';
        todayBtn.className = 'rounded-md px-2 py-1 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary';
        todayBtn.textContent = 'Today';
        const todayIso = toIso(new Date());
        if (this.isDateDisabled(todayIso)) {
            todayBtn.disabled = true;
            todayBtn.classList.add('opacity-40', 'cursor-not-allowed');
        }
        todayBtn.addEventListener('click', () => {
            const now = new Date();
            this.viewYear = now.getFullYear();
            this.viewMonth = now.getMonth();
            this.viewMode = 'days';
            if (this.mode === 'single') {
                this.selectDate(todayIso);
            } else {
                this.renderCalendar();
            }
        });

        const clearAction = document.createElement('button');
        clearAction.type = 'button';
        clearAction.className = 'rounded-md px-2 py-1 text-xs text-muted transition-colors hover:bg-elevated hover:text-primary';
        clearAction.textContent = 'Clear';
        clearAction.addEventListener('click', () => this.clear());

        footer.appendChild(todayBtn);
        footer.appendChild(clearAction);
        calWrap.appendChild(footer);

        outer.appendChild(calWrap);
        this.panel.appendChild(outer);
    }

    buildPresetsSidebar() {
        const aside = document.createElement('div');
        aside.className = 'flex flex-row flex-wrap gap-1 border-b border-subtle/60 p-2.5 sm:w-36 sm:flex-col sm:border-r sm:border-b-0';

        const list =
            this.mode === 'range'
                ? [
                      { key: 'today', label: 'Today' },
                      { key: 'yesterday', label: 'Yesterday' },
                      { key: 'last7', label: 'Last 7 days' },
                      { key: 'last30', label: 'Last 30 days' },
                      { key: 'thisMonth', label: 'This month' },
                  ]
                : [{ key: 'today', label: 'Today' }];

        list.forEach((item) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'rounded-lg px-2.5 py-1.5 text-left text-xs text-secondary transition-colors hover:bg-elevated hover:text-primary';
            btn.textContent = item.label;
            btn.addEventListener('click', () => this.applyPreset(item.key));
            aside.appendChild(btn);
        });

        return aside;
    }

    buildMonthsGrid() {
        const grid = document.createElement('div');
        grid.className = 'grid grid-cols-3 gap-1.5 py-2';
        for (let m = 0; m < 12; m++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            const isCurrent = m === this.viewMonth;
            btn.className = isCurrent
                ? 'rounded-lg bg-accent py-2 text-xs font-medium text-accent-foreground'
                : 'rounded-lg py-2 text-xs font-medium text-primary transition-colors hover:bg-elevated';
            try {
                btn.textContent = new Intl.DateTimeFormat(this.locale, { month: 'short' }).format(new Date(this.viewYear, m, 1));
            } catch {
                btn.textContent = String(m + 1);
            }
            btn.addEventListener('click', () => {
                this.viewMonth = m;
                this.viewMode = 'days';
                this.renderCalendar();
            });
            grid.appendChild(btn);
        }
        return grid;
    }

    buildYearsGrid() {
        const grid = document.createElement('div');
        grid.className = 'grid grid-cols-3 gap-1.5 py-2';
        const startY = Math.floor(this.viewYear / 12) * 12;
        for (let y = startY; y < startY + 12; y++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            const isCurrent = y === this.viewYear;
            btn.className = isCurrent
                ? 'rounded-lg bg-accent py-2 text-xs font-medium text-accent-foreground'
                : 'rounded-lg py-2 text-xs font-medium text-primary transition-colors hover:bg-elevated';
            btn.textContent = String(y);
            btn.addEventListener('click', () => {
                this.viewYear = y;
                this.viewMode = 'months';
                this.renderCalendar();
            });
            grid.appendChild(btn);
        }
        return grid;
    }

    buildDaysGrid() {
        const frag = document.createDocumentFragment();

        const weekRow = document.createElement('div');
        weekRow.className = 'mb-1 grid grid-cols-7 text-center';
        this.getWeekdayLabels().forEach((lbl) => {
            const span = document.createElement('span');
            span.className = 'py-1 text-[11px] font-medium text-muted';
            span.textContent = lbl;
            weekRow.appendChild(span);
        });
        frag.appendChild(weekRow);

        const daysGrid = document.createElement('div');
        daysGrid.className = 'grid grid-cols-7 gap-y-0.5';

        const firstOfMonth = new Date(this.viewYear, this.viewMonth, 1);
        const startDay = firstOfMonth.getDay();
        const gridStart = addDays(firstOfMonth, -startDay);
        const todayIso = toIso(new Date());

        let rangeStart = null;
        let rangeEnd = null;
        if (this.mode === 'range') {
            if (this.selectedDates.length >= 2) {
                [rangeStart, rangeEnd] = this.selectedDates;
            } else if (this.selectedDates.length === 1 && this.hoverIso) {
                [rangeStart, rangeEnd] = [this.selectedDates[0], this.hoverIso].sort();
            }
        }

        for (let i = 0; i < 42; i++) {
            const cellDate = addDays(gridStart, i);
            const iso = toIso(cellDate);
            const isOutside = cellDate.getMonth() !== this.viewMonth;
            const isDisabled = this.isDateDisabled(iso);
            const isToday = iso === todayIso;
            const isSelected = this.selectedDates.includes(iso);
            const isInRange = Boolean(rangeStart && rangeEnd && iso > rangeStart && iso < rangeEnd);
            const isRangeStart = Boolean(rangeStart && rangeEnd && iso === rangeStart && rangeStart !== rangeEnd);
            const isRangeEnd = Boolean(rangeStart && rangeEnd && iso === rangeEnd && rangeStart !== rangeEnd);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.dataset.iso = iso;
            if (isOutside) btn.dataset.outside = 'true';
            if (isToday) btn.dataset.today = 'true';
            if (isSelected) btn.dataset.selected = 'true';
            if (isInRange) btn.dataset.inRange = 'true';
            if (isRangeStart) btn.dataset.rangeStart = 'true';
            if (isRangeEnd) btn.dataset.rangeEnd = 'true';
            btn.disabled = isDisabled;

            btn.className = isDisabled
                ? 'lazy-dp-day flex h-8 w-full cursor-not-allowed items-center justify-center rounded-lg text-xs opacity-35'
                : 'lazy-dp-day flex h-8 w-full cursor-pointer items-center justify-center rounded-lg text-xs font-medium text-primary transition-colors duration-100 hover:bg-elevated';

            btn.textContent = String(cellDate.getDate());

            btn.addEventListener('click', () => this.selectDate(iso));
            if (this.mode === 'range' && this.selectedDates.length === 1 && !isDisabled) {
                btn.addEventListener('mouseenter', () => {
                    if (this.hoverIso !== iso) {
                        this.hoverIso = iso;
                        this.updateRangeHoverStyles();
                    }
                });
            }

            daysGrid.appendChild(btn);
        }

        frag.appendChild(daysGrid);
        return frag;
    }

    updateRangeHoverStyles() {
        if (!this.panel || this.mode !== 'range' || this.selectedDates.length !== 1 || !this.hoverIso) return;
        const [start, end] = [this.selectedDates[0], this.hoverIso].sort();
        this.panel.querySelectorAll('.lazy-dp-day').forEach((btn) => {
            const iso = btn.dataset.iso;
            if (!iso) return;
            btn.toggleAttribute('data-in-range', iso > start && iso < end);
            btn.toggleAttribute('data-range-start', iso === start && start !== end);
            btn.toggleAttribute('data-range-end', iso === end && start !== end);
        });
    }

    positionPanel() {
        if (!this.isOpen || !this.trigger || !this.panel) return;

        const rect = this.trigger.getBoundingClientRect();
        this.panel.style.transform = 'none';
        this.panel.style.top = '0px';
        this.panel.style.left = '0px';

        const origin = this.panel.getBoundingClientRect();
        const panelWidth = this.panel.offsetWidth || 288;
        const panelHeight = this.panel.offsetHeight || 320;
        const spaceBelow = window.innerHeight - rect.bottom - 12;
        const spaceAbove = rect.top - 12;
        const flipAbove = spaceBelow < Math.min(panelHeight, 260) && spaceAbove > spaceBelow;

        const targetLeft = Math.max(8, Math.min(rect.left, window.innerWidth - panelWidth - 8));
        const targetTop = flipAbove ? Math.max(8, rect.top - panelHeight - 6) : rect.bottom + 6;

        this.panel.style.left = `${targetLeft - origin.left}px`;
        this.panel.style.top = `${targetTop - origin.top}px`;
        this.panel.style.transform = '';
        this.panel.dataset.placement = flipAbove ? 'top' : 'bottom';
    }

    open() {
        if (this.isOpen || this.element.hasAttribute('data-disabled')) return;
        if (activePicker && activePicker !== this) {
            activePicker.close(true);
        }

        this.animControl?.stop?.();
        this.innerAnimControl?.stop?.();
        this.isOpen = true;
        activePicker = this;
        this.viewMode = 'days';
        this.hoverIso = null;

        this.element.setAttribute('data-open', 'true');
        this.trigger?.setAttribute('aria-expanded', 'true');
        this.renderCalendar();
        if (!prefersReducedMotion()) {
            this.panel.style.opacity = '0';
        }
        this.panel.classList.remove('hidden');
        this.positionPanel();

        window.addEventListener('scroll', this.repositionBound, true);
        window.addEventListener('resize', this.repositionBound);

        if (!prefersReducedMotion()) {
            const isTop = this.panel.dataset.placement === 'top';
            const yOffset = isTop ? 10 : -10;
            this.panel.style.transformOrigin = isTop ? 'bottom left' : 'top left';
            this.panel.style.filter = '';
            this.animControl = animate(
                this.panel,
                { opacity: [0, 1], y: [yOffset, 0], scale: [0.92, 1] },
                { type: 'spring', stiffness: 500, damping: 27, mass: 0.72 },
            );

            const inner = this.panel.firstElementChild;
            if (inner) {
                this.innerAnimControl = animate(
                    inner,
                    { opacity: [0, 1], y: [isTop ? 6 : -6, 0] },
                    { duration: 0.2, delay: 0.03, ease: [0.22, 1, 0.36, 1] },
                );
            }
        }
    }

    close(immediate = false) {
        if (!this.isOpen) return;

        this.isOpen = false;
        if (activePicker === this) activePicker = null;

        this.element.removeAttribute('data-open');
        this.trigger?.setAttribute('aria-expanded', 'false');
        window.removeEventListener('scroll', this.repositionBound, true);
        window.removeEventListener('resize', this.repositionBound);

        this.animControl?.stop?.();
        this.innerAnimControl?.stop?.();
        const finalize = () => {
            if (this.isOpen) return;
            this.panel.classList.add('hidden');
            this.panel.style.opacity = '';
            this.panel.style.transform = '';
            this.panel.style.transformOrigin = '';
            this.panel.style.filter = '';
            if (this.panel.firstElementChild) {
                this.panel.firstElementChild.style.opacity = '';
                this.panel.firstElementChild.style.transform = '';
            }
        };

        if (immediate || prefersReducedMotion()) {
            finalize();
            return;
        }

        const isTop = this.panel.dataset.placement === 'top';
        const yOffset = isTop ? 6 : -6;
        this.panel.style.transformOrigin = isTop ? 'bottom left' : 'top left';
        this.animControl = animate(
            this.panel,
            { opacity: [1, 0], y: [0, yOffset], scale: [1, 0.94] },
            { duration: 0.12, ease: [0.4, 0, 1, 1] },
        );
        this.animControl.then(finalize);
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }
}

function resolvePicker(id) {
    if (!id) return null;
    const trigger = document.getElementById(id);
    const root = trigger?.closest('[data-lazy-datepicker]') ?? (trigger?.hasAttribute('data-lazy-datepicker') ? trigger : null);
    return root ? DatePickerComponent.getOrCreateInstance(root) : null;
}

export const LazyDatePicker = {
    open(id) {
        resolvePicker(id)?.open();
    },
    close(id = null) {
        if (id) {
            resolvePicker(id)?.close();
        } else {
            activePicker?.close();
        }
    },
    closeAll() {
        activePicker?.close(true);
    },
    getValue(id) {
        return resolvePicker(id)?.getValue() ?? null;
    },
    setValue(id, value) {
        resolvePicker(id)?.setValue(value);
    },
    clear(id) {
        resolvePicker(id)?.clear();
    },
};

window.LazyDatePicker = LazyDatePicker;

LazyUI.on('click', '[data-lazy-datepicker-clear]', (btn, event) => {
    event.stopPropagation();
    const root = btn.closest('[data-lazy-datepicker]');
    if (!root) return;
    DatePickerComponent.getOrCreateInstance(root).clear();
});

LazyUI.on('click', '[data-lazy-datepicker-trigger]', (trigger, event) => {
    if (event.target.closest('[data-lazy-datepicker-clear]')) return;
    const root = trigger.closest('[data-lazy-datepicker]');
    if (!root) return;
    DatePickerComponent.getOrCreateInstance(root).toggle();
});

LazyUI.on('click', null, (target, event) => {
    if (!activePicker) return;
    const path = event?.composedPath?.() ?? [];
    if (path.includes(activePicker.element) || (activePicker.panel && path.includes(activePicker.panel))) {
        return;
    }
    if (target instanceof Node && !activePicker.element.contains(target)) {
        activePicker.close();
    }
});

LazyUI.on('keydown', '[data-lazy-datepicker]', (root, event) => {
    const instance = DatePickerComponent.getOrCreateInstance(root);
    if (!instance.isOpen && (event.key === 'Enter' || event.key === ' ' || event.key === 'ArrowDown')) {
        if (event.target === instance.trigger) {
            event.preventDefault();
            instance.open();
        }
        return;
    }

    if (instance.isOpen && event.key === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        instance.close();
        instance.trigger?.focus();
    } else if (instance.isOpen && event.key === 'Tab') {
        instance.close(true);
    }
});

LazyUI.onNavigate(() => {
    LazyDatePicker.closeAll();
});
