{{-- One post of <x-kole::qa-list> (question or answer). --}}
<div class="kl-qa-post">
    <x-kole::avatar :name="$post['author']['name'] ?? ''" :photo="$post['author']['photo'] ?? null" size="2rem" />
    <div class="kl-qa-post-body">
        <div class="kl-qa-meta">
            <strong>{{ $post['author']['name'] ?? '' }}</strong>
            @if (! empty($post['instructor']))
                <x-kole::badge color="primary" appearance="soft" format="pill" size="small" icon="shield-check" :label="$badge" />
            @endif
            <span class="kl-qa-date">{!! $when($post['date'] ?? '') !!}</span>
        </div>
        @if ($title)
            <h3 class="kl-qa-title">{{ $title }}</h3>
        @endif
        <div class="kl-qa-text">{{ $post['text'] ?? '' }}</div>
        @if (! empty($post['attachments']))
            <ul class="kl-qa-files">
                @foreach ($post['attachments'] as $file)
                    <li><a href="{{ \Celke\Kole\Url::link($file['href'] ?? null) }}" download>{!! \Celke\Kole\Icons::svg('paperclip') !!}{{ $file['name'] ?? '' }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
