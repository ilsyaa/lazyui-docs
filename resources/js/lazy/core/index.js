// LazyUI Core Barrel Export
import { animate, prefersReducedMotion, spring } from './animate.js';
import { LazyBaseComponent } from './base-component.js';
import { on } from './event-handler.js';
import { onNavigate } from './navigate.js';
import { scrollLock } from './scroll-lock.js';

export { animate, LazyBaseComponent, on, onNavigate, prefersReducedMotion, scrollLock, spring };

export const LazyUI = {
    BaseComponent: LazyBaseComponent,
    animate,
    spring,
    on,
    onNavigate,
    scrollLock,
};

window.LazyUI = LazyUI;
window.LazyBaseComponent = LazyBaseComponent;
