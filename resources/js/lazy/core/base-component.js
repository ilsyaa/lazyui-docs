// LazyUI BaseComponent (WeakMap instance store, CustomEvent emitter, dispose)

const instanceStore = new WeakMap();

export class LazyBaseComponent {
    static DATA_KEY = 'lazy.component';

    constructor(element) {
        this.element = element;

        let map = instanceStore.get(element);
        if (!map) {
            map = new Map();
            instanceStore.set(element, map);
        }
        map.set(this.constructor.DATA_KEY, this);
    }

    static getInstance(element) {
        if (!element) return null;
        return instanceStore.get(element)?.get(this.DATA_KEY) ?? null;
    }

    static getOrCreateInstance(element) {
        if (!element) return null;
        return this.getInstance(element) ?? new this(element);
    }

    emit(name, detail = null) {
        return this.element.dispatchEvent(
            new CustomEvent(name, {
                bubbles: true,
                cancelable: true,
                detail,
            }),
        );
    }

    dispose() {
        const map = instanceStore.get(this.element);
        if (map) {
            map.delete(this.constructor.DATA_KEY);
            if (map.size === 0) {
                instanceStore.delete(this.element);
            }
        }
    }
}
