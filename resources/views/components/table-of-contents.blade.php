{{-- "On this page" (kole-react's TableOfContents): items [['id', 'label']] of the headings; the one in view is marked while scrolling. --}}
@props(['items' => [], 'title' => null])
<nav {{ $attributes->class(['kl-toc']) }} aria-label="{{ $title ?? __('kole::messages.site.onThisPage') }}" data-kl-toc>
    <div class="kl-toc-title">{{ $title ?? __('kole::messages.site.onThisPage') }}</div>
    <ol class="kl-toc-list">
        @foreach ($items as $k => $i)
            <li><a @class(['kl-toc-link', 'is-current' => $k === 0]) href="#{{ $i['id'] }}" @if ($k === 0) aria-current="location" @endif>{{ $i['label'] }}</a></li>
        @endforeach
    </ol>
</nav>
