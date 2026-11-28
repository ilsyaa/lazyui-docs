// LazyUI Core (Central Event Dispatcher + LazyBaseComponent + Navigate Hooks)
import './core/index.js';

// Auto-import published layout partials & component scripts
import.meta.glob('./layouts/*.js', { eager: true });
import.meta.glob('./components/*.js', { eager: true });
