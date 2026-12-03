{{-- "New transaction" (kole-react's NewTransactionButton): the main part opens an expense, the arrow picks the type. --}}
@props(['size' => 'medium'])
@php use Workbench\App\Docs\DemoFinance as F; @endphp
<x-kole::dropdown-menu :label="t('pages.finance.texts.newTransaction')" icon="plus" split :size="$size" align="end" :main-href="F::url(['new' => 'expense'])" :items="[
    ['id' => 'expense', 'label' => t('pages.finance.texts.expense'), 'icon' => 'trending-down', 'href' => F::url(['new' => 'expense'])],
    ['id' => 'income', 'label' => t('pages.finance.texts.income'), 'icon' => 'trending-up', 'href' => F::url(['new' => 'income'])],
    ['id' => 'transfer', 'label' => t('pages.finance.texts.transfer'), 'icon' => 'arrow-left-right', 'href' => F::url(['new' => 'transfer'])],
]" />
