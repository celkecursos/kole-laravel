/* ============================================================
   Texts of kole.js in the app's language. <x-kole::initial-theme> prints them
   in <script type="application/json" id="kl-messages"> (Celke\Kole\Messages);
   without it, the Portuguese below is used.
   ============================================================ */

const FALLBACK = {
  lightTheme: 'Tema claro',
  darkTheme: 'Tema escuro',
  density: 'Densidade: :name',
  compact: 'Compacta',
  comfortable: 'Confortável',
  spacious: 'Espaçosa',
  collapseMenu: 'Recolher menu',
  expandMenu: 'Expandir menu',
  searchFound: ':n item de menu encontrado|:n itens de menu encontrados',
  searchNothing: 'Nenhum item de menu encontrado.',
  searchMenu: 'Menu',
  searchOverflow: '…e mais :n item no menu|…e mais :n itens no menu',
  confirmTitle: 'Confirmar?',
  confirm: 'Confirmar',
  cancel: 'Cancelar',
  showPassword: 'Mostrar senha',
  hidePassword: 'Ocultar senha',
  copyFailed: 'Não foi possível copiar',
  clipboardBlocked: 'O navegador bloqueou o acesso à área de transferência.',
  codeCopied: 'Código copiado',
  copyCode: 'Copiar código',
  showAmounts: 'Mostrar valores',
  hideAmounts: 'Ocultar valores',
};

let loaded = null;
function all() {
  if (loaded) return loaded;
  try {
    loaded = { ...FALLBACK, ...JSON.parse(document.getElementById('kl-messages')?.textContent || '{}') };
  } catch {
    loaded = { ...FALLBACK };
  }
  return loaded;
}

/**
 * msg('density', { name: 'Compacta' }) → "Densidade: Compacta". A text with "one|other" picks by `n`
 * (Laravel's trans_choice format).
 */
export function msg(key, values = {}) {
  // 'validation.invalidCpf' → the group's entry
  let text = all()[key] ?? key.split('.').reduce((node, k) => (node && typeof node === 'object' ? node[k] : undefined), all()) ?? key;
  if (typeof text !== 'string') text = key;
  if (text.includes('|')) {
    const [one, other] = text.split('|');
    text = Number(values.n) === 1 ? one : other ?? one;
  }
  return text.replace(/:(\w+)/g, (whole, k) => (k in values ? String(values[k]) : whole));
}
