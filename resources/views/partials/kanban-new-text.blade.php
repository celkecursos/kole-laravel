{{-- The kanban's small form (new card, new column, rename): Enter confirms, Esc gives up. $kind: card · column · rename. --}}
@php
    $text = match ($kind) {
        'card' => ['label' => __('kole::messages.kanban.newCardTitle', ['name' => $title ?? '']), 'placeholder' => __('kole::messages.kanban.cardTitle'), 'confirm' => __('kole::messages.common.add')],
        'column' => ['label' => __('kole::messages.kanban.newColumnName'), 'placeholder' => __('kole::messages.kanban.columnName'), 'confirm' => __('kole::messages.common.add')],
        default => ['label' => __('kole::messages.kanban.renameColumn', ['name' => $title ?? '']), 'placeholder' => __('kole::messages.kanban.columnName'), 'confirm' => __('kole::messages.common.save')],
    };
@endphp
<form class="kl-kanban-new" data-kl-kanban-form="{{ $kind }}" @if ($hidden) hidden @endif novalidate>
    @if ($kind === 'card')
        <textarea rows="2" class="kl-input kl-kanban-new-field" placeholder="{{ $text['placeholder'] }}" aria-label="{{ $text['label'] }}"></textarea>
    @else
        <input type="text" class="kl-input kl-kanban-new-field" placeholder="{{ $text['placeholder'] }}" aria-label="{{ $text['label'] }}" @if ($kind === 'rename') value="{{ $title ?? '' }}" @endif>
    @endif
    <div class="kl-kanban-new-actions">
        <x-kole::button type="submit" :label="$text['confirm']" size="small" />
        <x-kole::button :label="__('kole::messages.common.cancel')" appearance="text" severity="secondary" size="small" data-kl-kanban-cancel />
    </div>
</form>
