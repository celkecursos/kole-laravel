{{--
    Item dos menus da topbar (usuário, desenvolvimento). $item:
    rotulo, icone, href, metodo ('get' padrão; 'post', 'delete'… viram <form> com CSRF),
    destrutivo, divisorAntes, alvo ('_blank'), confirmar (mensagem de confirmação).
--}}
@php
    $metodo = strtoupper((string) ($item['metodo'] ?? 'GET'));
    $href = \Celke\Kole\Url::link($item['href'] ?? null);
    $classes = \Illuminate\Support\Arr::toCssClasses(['lp-tb-menu-item', 'lp-danger' => ! empty($item['destrutivo'])]);
    $novaAba = ($item['alvo'] ?? null) === '_blank';
@endphp
@if (! empty($item['divisorAntes']))
    <div class="lp-tb-menu-ln" aria-hidden="true"></div>
@endif
@if ($metodo === 'GET')
    <a class="{{ $classes }}" href="{{ $href }}"
       @if ($novaAba) target="_blank" rel="noopener noreferrer" @endif
       @if (! empty($item['confirmar'])) data-lp-confirmar="{{ $item['confirmar'] }}" @endif>
        {!! \Celke\Kole\Icones::svg($item['icone'] ?? null) !!}
        <span>{{ $item['rotulo'] }}</span>
    </a>
@else
    <form class="lp-form-inline" method="POST" action="{{ $href }}"
          @if (! empty($item['confirmar'])) data-lp-confirmar="{{ $item['confirmar'] }}" @endif>
        @csrf
        @if ($metodo !== 'POST')
            @method($metodo)
        @endif
        <button type="submit" class="{{ $classes }}">
            {!! \Celke\Kole\Icones::svg($item['icone'] ?? null) !!}
            <span>{{ $item['rotulo'] }}</span>
        </button>
    </form>
@endif
