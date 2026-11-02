/* celke/kole-laravel — aplica tema e densidade ANTES da primeira pintura
   (sem o clarão branco de quem usa o tema escuro). Mesma chave e mesmos
   valores do kole-react (`lp-preferencias`), então a escolha vale nas
   páginas Blade e nas Inertia do mesmo app.

   Vai no <head>, como script clássico (sem type="module" nem defer), pela
   <x-kole::tema-inicial />. Os padrões vêm do próprio <script>:
   data-tema="sistema|claro|escuro" e data-densidade="compacta|confortavel|espacosa". */
(function () {
  var s = document.currentScript;
  var p = {};
  try {
    p = JSON.parse(localStorage.getItem('lp-preferencias') || '{}') || {};
  } catch (e) {}
  var temas = { claro: 'light', escuro: 'dark', sistema: 'system' };
  var densidades = { compacta: 'density-compact', confortavel: 'density-comfortable', espacosa: 'density-cozy' };
  var t = temas[p.tema] ? p.tema : (s && temas[s.dataset.tema]) ? s.dataset.tema : 'sistema';
  var h = document.documentElement;
  h.setAttribute('data-theme', temas[t]);
  var escuro = t === 'escuro';
  if (t === 'sistema') {
    try {
      escuro = window.matchMedia('(prefers-color-scheme: dark)').matches;
    } catch (e) {}
  }
  if (escuro) h.setAttribute('data-lp-escuro', '');
  var d = densidades[p.densidade] || densidades[s && s.dataset.densidade] || densidades.confortavel;
  h.classList.add(d);
})();
