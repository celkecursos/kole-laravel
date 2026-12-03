/* celke/kole-laravel — applies theme and density BEFORE the first paint
   (no white flash for whoever uses the dark theme). Same key and values as
   kole-react (`kl-preferences`, reading the 0.x `lp-preferencias` while the new
   one doesn't exist), so the choice holds on the Blade and Inertia pages of the
   same app.

   Goes in the <head>, as a classic script (no type="module" nor defer), through
   <x-kole::initial-theme />. The defaults come from the <script> itself:
   data-theme="system|light|dark" and data-density="compact|comfortable|spacious". */
(function () {
  var s = document.currentScript;
  var saved = {};
  try {
    saved = JSON.parse(localStorage.getItem('kl-preferences') || localStorage.getItem('lp-preferencias') || '{}') || {};
  } catch (e) {}
  // 0.x values (in Portuguese) → 1.0
  var old = { claro: 'light', escuro: 'dark', sistema: 'system', compacta: 'compact', confortavel: 'comfortable', espacosa: 'spacious' };
  var themes = { light: 1, dark: 1, system: 1 };
  var densities = { compact: 'density-compact', comfortable: 'density-comfortable', spacious: 'density-cozy' };
  var theme = old[saved.theme || saved.tema] || saved.theme || saved.tema;
  if (!themes[theme]) theme = s && themes[s.dataset.theme] ? s.dataset.theme : 'system';
  var html = document.documentElement;
  html.setAttribute('data-theme', theme);
  var dark = theme === 'dark';
  if (theme === 'system') {
    try {
      dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    } catch (e) {}
  }
  if (dark) html.setAttribute('data-kl-dark', '');
  var density = old[saved.density || saved.densidade] || saved.density || saved.densidade;
  html.classList.add(densities[density] || densities[s && s.dataset.density] || densities.comfortable);
})();
