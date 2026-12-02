{{-- A customer's quote (kole-react's TestimonialCard): text, name, role, photo, rating (0–5). --}}
@props(['text' => '', 'name' => '', 'role' => null, 'photo' => null, 'rating' => 5])
@php $stars = max(0, min(5, (int) round($rating))); @endphp
<figure {{ $attributes->class(['kl-testimonial']) }}>
    @if ($stars > 0)
        <div class="kl-testimonial-note" role="img" aria-label="{{ __('kole::messages.site.rating', ['n' => $stars]) }}">{{ str_repeat('★', $stars) }}<span class="kl-testimonial-note-empty">{{ str_repeat('★', 5 - $stars) }}</span></div>
    @endif
    <blockquote class="kl-testimonial-text">“{{ $text }}”</blockquote>
    <figcaption class="kl-testimonial-author">
        <x-kole::avatar :name="$name" :photo="$photo" size="2.5rem" />
        <span>
            <span class="kl-testimonial-name">{{ $name }}</span>
            @if ($role)
                <span class="kl-testimonial-role">{{ $role }}</span>
            @endif
        </span>
    </figcaption>
</figure>
