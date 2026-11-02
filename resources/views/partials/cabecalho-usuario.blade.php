<div class="lp-tb-menu-head">
    {!! $avatar !!}
    <div class="lp-tb-menu-head-tx">
        <div class="lp-profile-name">{{ $usuario['nome'] ?? '' }}</div>
        @if (! empty($usuario['cargo']))
            <div class="lp-profile-role">{{ $usuario['cargo'] }}</div>
        @endif
    </div>
</div>
