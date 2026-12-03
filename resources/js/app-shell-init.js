/* celke/kole-laravel — initial state of <x-kole::app-shell>, before the first
   paint: narrow screen/mobile and collapsed sidebar (remembered in the same key
   as kole-react, `kl-sidebar-expanded`, reading the 0.x `lp-sidebar-expandida`
   while the new one doesn't exist). Without it, the sidebar would paint open and
   only then close, on every navigation.

   Runs as a classic script right after the .kl-layout opens (the app shell
   itself puts it there). The rest of the behavior lives in kole.js. */
(function () {
  var s = document.currentScript;
  var layout = s && s.parentElement;
  if (!layout) return;
  var matches = function (q) {
    try {
      return window.matchMedia(q).matches;
    } catch (e) {
      return false;
    }
  };
  var narrow = matches('(max-width: 64rem)');
  var mobile = matches('(max-width: 48rem)');
  var expanded = true;
  try {
    var saved = localStorage.getItem('kl-sidebar-expanded');
    if (saved === null) saved = localStorage.getItem('lp-sidebar-expandida');
    expanded = saved !== '0';
  } catch (e) {}
  if (narrow) expanded = false;
  layout.classList.toggle('kl-vp-narrow', narrow);
  layout.classList.toggle('kl-vp-mobile', mobile);
  layout.classList.toggle('kl-sidebar-expanded', expanded);
})();
