{{-- A section of the demo pages, like kole-react's <Block>: title, optional description, content. --}}
@props(['title', 'description' => null])
<section {{ $attributes->class(['demo-block']) }}>
    <h2 class="demo-block-title">{{ $title }}</h2>
    @if ($description)
        <p class="demo-block-desc">{{ $description }}</p>
    @endif
    <div class="demo-block-body">{{ $slot }}</div>
</section>
