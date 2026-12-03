{{--
    Notices in the corner of the screen. Shows the session messages set in
    config('kole.flash') — e.g. return back()->with('sucesso', 'Salvo.') — and the
    ones from Kole.toast({ severity: 'success', title: 'Salvo' }). <x-kole::app-shell>
    already includes it; on a page without it, add it once.

    The message can be text or ['title' => …, 'detail' => …].
--}}
@props(['position' => 'top-right'])
@once
    @php
        $icons = ['success' => 'circle-check', 'info' => 'info', 'warning' => 'triangle-alert', 'danger' => 'circle-x'];
        $positions = ['top-left', 'top-center', 'top-right', 'middle-left', 'middle-center', 'middle-right', 'bottom-left', 'bottom-center', 'bottom-right'];
        $position = in_array($position, $positions, true) ? $position : 'top-right';
        $messages = [];
        if (app()->bound('session.store')) {
            foreach ((array) config('kole.flash', []) as $key => $sev) {
                $value = \Celke\Kole\Legacy::keys(session($key));
                if ($value === null || $value === '' || ! isset($icons[$sev])) {
                    continue;
                }
                foreach (is_array($value) && ! isset($value['title']) ? $value : [$value] as $m) {
                    $messages[] = is_array($m)
                        ? ['sev' => $sev, 'title' => (string) ($m['title'] ?? ''), 'detail' => isset($m['detail']) ? (string) $m['detail'] : null]
                        : ['sev' => $sev, 'title' => (string) $m, 'detail' => null];
                }
            }
        }
    @endphp
    <div data-kl-toasts>
        <div class="kl-sr" aria-live="polite" data-kl-toasts-live>
            @foreach ($messages as $m)
                @if ($m['sev'] !== 'danger'){{ $m['title'] }}. {{ $m['detail'] }}@endif
            @endforeach
        </div>
        <div class="kl-toasts kl-toasts--{{ $position }}">
            @foreach ($messages as $m)
                @include('kole::partials.toast', ['sev' => $m['sev'], 'title' => $m['title'], 'detail' => $m['detail'], 'icon' => $icons[$m['sev']], 'duration' => $m['sev'] === 'danger' ? 8000 : 5000])
            @endforeach
        </div>
        {{-- icons Kole.toast({ icon }) may ask for --}}
        @foreach (['bell', 'info', 'circle-check', 'circle-x', 'triangle-alert', 'star', 'heart', 'mail', 'message-circle', 'shopping-cart', 'save', 'trash-2', 'upload', 'download'] as $name)
            <template data-kl-toast-icon="{{ $name }}">{!! \Celke\Kole\Icons::svg($name, 'kl-toast-icon') !!}</template>
        @endforeach
        @foreach ($icons as $sev => $icon)
            <template data-kl-toast-template="{{ $sev }}">@include('kole::partials.toast', ['sev' => $sev, 'title' => '', 'detail' => '', 'icon' => $icon, 'duration' => null])</template>
        @endforeach
    </div>
@endonce
