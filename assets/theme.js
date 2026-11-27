/* Apply the saved appearance before the page is drawn; learning state stays separate. */
(() => {
  'use strict';
  const key = 'skola-theme';
  const root = document.documentElement;
  const normalize = value => value === 'minecraft' ? 'minecraft' : 'paper';
  let theme = 'paper';
  try { theme = normalize(localStorage.getItem(key)); } catch (_) { /* Private browsing still allows switching. */ }
  root.dataset.theme = theme;

  document.addEventListener('DOMContentLoaded', () => {
    const control = document.getElementById('site-theme');
    const toolbar = document.getElementById('theme-switcher');
    if (!control || !toolbar) return;
    control.value = theme;
    document.querySelector('main').prepend(toolbar);
    toolbar.hidden = false;
    control.addEventListener('change', () => {
      theme = normalize(control.value);
      root.dataset.theme = theme;
      try { localStorage.setItem(key, theme); } catch (_) { /* The current page remains usable. */ }
    });
    window.addEventListener('storage', event => {
      if (event.key !== key && event.key !== null) return;
      theme = normalize(event.newValue);
      root.dataset.theme = theme;
      control.value = theme;
    });
  });
})();
