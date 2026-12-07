import { animate, LazyBaseComponent, LazyUI, prefersReducedMotion } from '../core/index.js';

const activeStats = new Set();

const ARROW_UP_SVG =
    '<svg data-lazy-stat-arrow class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 17 10-10"/><path d="M7 7h10v10"/></svg>';
const ARROW_DOWN_SVG =
    '<svg data-lazy-stat-arrow class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 7 10 10"/><path d="M17 7v10H7"/></svg>';

function parseNumericDisplay(raw) {
    const str = String(raw ?? '').trim();
    const match = str.match(/^([^\d\-+]*?)([\-+]?[\d,]+(?:\.\d+)?)(.*)$/);
    if (!match) {
        return null;
    }

    const prefix = match[1];
    const numStr = match[2];
    const suffix = match[3];
    const hasComma = numStr.includes(',');
    const decimals = numStr.includes('.') ? numStr.split('.')[1].length : 0;
    const number = Number.parseFloat(numStr.replace(/,/g, ''));

    if (!Number.isFinite(number)) {
        return null;
    }

    return { prefix, number, decimals, hasComma, suffix };
}

function formatNumericDisplay(val, template) {
    const fixed = val.toFixed(template.decimals);
    const [intPart, decPart] = fixed.split('.');
    const formattedInt = template.hasComma ? intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',') : intPart;
    return `${template.prefix}${formattedInt}${decPart !== undefined ? `.${decPart}` : ''}${template.suffix}`;
}

function detectTrend(delta, explicitTrend = null) {
    if (explicitTrend) return explicitTrend;
    const trimmed = String(delta || '').trim();
    if (trimmed.startsWith('+')) return 'up';
    if (trimmed.startsWith('-')) return 'down';
    return 'neutral';
}

class StatComponent extends LazyBaseComponent {
    static DATA_KEY = 'lazy.stat';

    constructor(element) {
        super(element);
        this.valueAnim = null;
        this.enterAnim = null;
        this.deltaAnim = null;
        this.currentNumber = this.readCurrentNumber();
        activeStats.add(this);
    }

    readCurrentNumber() {
        const valueEl = this.element.querySelector('[data-lazy-stat-value]');
        const parsed = parseNumericDisplay(valueEl?.textContent);
        return parsed ? parsed.number : null;
    }

    animateEntrance(index = 0) {
        if (prefersReducedMotion()) return;

        if (this.element.dataset.animate !== 'false') {
            this.enterAnim?.stop?.();
            this.enterAnim = animate(
                this.element,
                { opacity: [0, 1], y: [8, 0] },
                { duration: 0.28, delay: Math.min(index * 0.04, 0.24), ease: [0.22, 1, 0.36, 1] },
            );
        }

        if (this.element.dataset.countUp !== 'false') {
            const valueEl = this.element.querySelector('[data-lazy-stat-value]');
            const parsed = parseNumericDisplay(valueEl?.textContent);
            if (valueEl && parsed) {
                this.animateValueTo(0, parsed);
            }
        }
    }

    animateValueTo(fromNumber, targetTemplate) {
        const valueEl = this.element.querySelector('[data-lazy-stat-value]');
        if (!valueEl) return;

        this.valueAnim?.stop?.();
        this.currentNumber = targetTemplate.number;

        if (prefersReducedMotion()) {
            valueEl.textContent = formatNumericDisplay(targetTemplate.number, targetTemplate);
            return;
        }

        const start = Number.isFinite(fromNumber) ? fromNumber : 0;
        this.valueAnim = animate(start, targetTemplate.number, {
            duration: 0.55,
            ease: [0.22, 1, 0.36, 1],
            onUpdate: (latest) => {
                valueEl.textContent = formatNumericDisplay(latest, targetTemplate);
            },
            onComplete: () => {
                valueEl.textContent = formatNumericDisplay(targetTemplate.number, targetTemplate);
            },
        });
    }

    update(payload = {}) {
        if (payload.label !== undefined) {
            const labelEl = this.element.querySelector('[data-lazy-stat-label]');
            if (labelEl) labelEl.textContent = String(payload.label);
        }

        if (payload.value !== undefined) {
            const valueEl = this.element.querySelector('[data-lazy-stat-value]');
            if (valueEl) {
                const parsed = parseNumericDisplay(payload.value);
                if (parsed) {
                    const prev = this.readCurrentNumber() ?? this.currentNumber ?? 0;
                    this.animateValueTo(prev, parsed);
                } else {
                    valueEl.textContent = String(payload.value);
                }
            }
        }

        if (payload.delta !== undefined || payload.trend !== undefined) {
            const deltaEl = this.element.querySelector('[data-lazy-stat-delta]');
            if (deltaEl) {
                const textEl = deltaEl.querySelector('[data-lazy-stat-delta-text]');
                const nextDelta = payload.delta !== undefined ? String(payload.delta) : textEl?.textContent || '';
                const nextTrend = detectTrend(nextDelta, payload.trend ?? null);

                if (textEl) textEl.textContent = nextDelta;

                deltaEl.dataset.trend = nextTrend;
                deltaEl.classList.remove('bg-success/12', 'text-success', 'bg-danger/12', 'text-danger', 'bg-elevated', 'text-secondary');
                if (nextTrend === 'up') {
                    deltaEl.classList.add('bg-success/12', 'text-success');
                } else if (nextTrend === 'down') {
                    deltaEl.classList.add('bg-danger/12', 'text-danger');
                } else {
                    deltaEl.classList.add('bg-elevated', 'text-secondary');
                }

                deltaEl.querySelector('[data-lazy-stat-arrow]')?.remove();
                if (nextTrend === 'up' || nextTrend === 'down') {
                    deltaEl.insertAdjacentHTML('afterbegin', nextTrend === 'up' ? ARROW_UP_SVG : ARROW_DOWN_SVG);
                }

                if (!prefersReducedMotion()) {
                    this.deltaAnim?.stop?.();
                    this.deltaAnim = animate(deltaEl, { scale: [0.92, 1.05, 1] }, { duration: 0.24, ease: [0.22, 1, 0.36, 1] });
                }
            }
        }

        if (payload.description !== undefined) {
            const descEl = this.element.querySelector('[data-lazy-stat-desc]');
            if (descEl) descEl.textContent = String(payload.description);
        }

        this.emit('lazy-stat-update', {
            id: this.element.id || null,
            value: this.element.querySelector('[data-lazy-stat-value]')?.textContent?.trim() ?? null,
            delta: this.element.querySelector('[data-lazy-stat-delta-text]')?.textContent?.trim() ?? null,
        });
    }

    destroy() {
        this.valueAnim?.stop?.();
        this.enterAnim?.stop?.();
        this.deltaAnim?.stop?.();
        activeStats.delete(this);
    }
}

function initAllStats() {
    document.querySelectorAll('[data-lazy-stat]').forEach((el, idx) => {
        if (el.dataset.lazyStatInit === 'true') return;
        el.dataset.lazyStatInit = 'true';
        StatComponent.getOrCreateInstance(el).animateEntrance(idx);
    });
}

function destroyAllStats() {
    Array.from(activeStats).forEach((inst) => {
        inst.destroy();
        inst.dispose();
    });
}

const offNavigate = LazyUI.onNavigate(destroyAllStats);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllStats);
} else {
    initAllStats();
}
document.addEventListener('livewire:navigated', initAllStats);

if (import.meta.hot) {
    import.meta.hot.dispose(() => {
        destroyAllStats();
        offNavigate?.();
        document.removeEventListener('DOMContentLoaded', initAllStats);
        document.removeEventListener('livewire:navigated', initAllStats);
    });
}

function resolveStat(target) {
    const el = typeof target === 'string' ? document.getElementById(target) : target;
    return el ? StatComponent.getOrCreateInstance(el) : null;
}

window.LazyStat = {
    update(target, payload) {
        resolveStat(target)?.update(payload);
    },
    setValue(target, value) {
        resolveStat(target)?.update({ value });
    },
    animate(target) {
        resolveStat(target)?.animateEntrance(0);
    },
    get(target) {
        const inst = resolveStat(target);
        if (!inst) return null;
        return {
            value: inst.element.querySelector('[data-lazy-stat-value]')?.textContent?.trim() ?? null,
            delta: inst.element.querySelector('[data-lazy-stat-delta-text]')?.textContent?.trim() ?? null,
            trend: inst.element.querySelector('[data-lazy-stat-delta]')?.dataset.trend ?? null,
        };
    },
};
