import Alpine from "alpinejs";
window.Alpine = Alpine;

// Guard against double-start in dev HMR
if (!window.__ALPINE_STARTED__) {
  Alpine.start();
  window.__ALPINE_STARTED__ = true;
}
