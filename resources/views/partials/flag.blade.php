{{-- Language flag in our own SVG (flag emoji doesn't show on Windows), the same drawing as kole-react's Flag. $language --}}
@if ($language === 'pt-BR')
    <svg class="kl-flag" viewBox="0 0 30 20" width="1.35em" height="0.9em" aria-hidden="true" focusable="false"><rect width="30" height="20" fill="#009b3a"/><path d="M15 2.2 27.3 10 15 17.8 2.7 10Z" fill="#fedf00"/><circle cx="15" cy="10" r="4.6" fill="#002776"/><path d="M10.6 9.1c2.9-.5 6.1.1 8.7 1.6" stroke="#fff" stroke-width=".9" fill="none"/></svg>
@elseif ($language === 'en')
    <svg class="kl-flag" viewBox="0 0 30 20" width="1.35em" height="0.9em" aria-hidden="true" focusable="false"><rect width="30" height="20" fill="#fff"/>@foreach ([0, 2, 4, 6, 8, 10, 12] as $i)<rect y="{{ $i * 20 / 13 }}" width="30" height="{{ 20 / 13 }}" fill="#b22234"/>@endforeach<rect width="13" height="{{ 20 / 13 * 7 }}" fill="#3c3b6e"/>@foreach ([0, 1, 2] as $l)@foreach ([0, 1, 2, 3] as $c)<circle cx="{{ 2 + $c * 3 }}" cy="{{ 2.2 + $l * 3.4 }}" r=".65" fill="#fff"/>@endforeach @endforeach</svg>
@elseif ($language === 'es')
    <svg class="kl-flag" viewBox="0 0 30 20" width="1.35em" height="0.9em" aria-hidden="true" focusable="false"><rect width="30" height="20" fill="#aa151b"/><rect y="5" width="30" height="10" fill="#f1bf00"/><rect x="7" y="7.5" width="3" height="5" rx=".6" fill="#aa151b" opacity=".75"/></svg>
@else
    {!! \Celke\Kole\Icons::svg('globe', 'kl-flag') !!}
@endif
