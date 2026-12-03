<div class="kl-tb-menu-head">
    {!! $avatar !!}
    <div class="kl-tb-menu-head-text">
        <div class="kl-profile-name">{{ $user['name'] ?? '' }}</div>
        @if (! empty($user['role']))
            <div class="kl-profile-role">{{ $user['role'] }}</div>
        @endif
    </div>
</div>
