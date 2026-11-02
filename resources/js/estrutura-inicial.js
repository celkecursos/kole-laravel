/* celke/kole-laravel — estado inicial da <x-kole::estrutura>, antes da
   primeira pintura: tela estreita/celular e sidebar recolhida (lembrada na
   mesma chave do kole-react, `lp-sidebar-expandida`). Sem isso, a sidebar
   pintaria aberta e só depois fecharia, a cada navegação.

   Roda como script clássico logo depois de abrir o .lp-layout (a própria
   estrutura o coloca ali). O resto do comportamento fica no kole.js. */
(function () {
  var s = document.currentScript;
  var l = s && s.parentElement;
  if (!l) return;
  var mq = function (q) {
    try {
      return window.matchMedia(q).matches;
    } catch (e) {
      return false;
    }
  };
  var estreito = mq('(max-width: 64rem)');
  var movel = mq('(max-width: 48rem)');
  var expandida = true;
  try {
    expandida = localStorage.getItem('lp-sidebar-expandida') !== '0';
  } catch (e) {}
  if (estreito) expandida = false;
  l.classList.toggle('lp-vp-narrow', estreito);
  l.classList.toggle('lp-vp-mobile', movel);
  l.classList.toggle('lp-sidebar-expanded', expandida);
})();
