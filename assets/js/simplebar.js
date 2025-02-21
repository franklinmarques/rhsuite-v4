import SimpleBar from 'simplebar'; // or "import 'simplebar';" if you don't want to use it manually.
window.SimpleBar = SimpleBar;

// You will need a ResizeObserver polyfill for browsers that don't support it! (iOS Safari, Edge, ...)
import ResizeObserver from 'resize-observer-polyfill';

window.ResizeObserver = ResizeObserver;
