<?php

namespace Workbench\App\Docs;

/** The signed-in person's profile on /profile (kole-react's INITIAL_PROFILE), kept in the session. */
class DemoProfile
{
    public const FORMS = [
        'edit' => ['route' => '/profile/edit', 'label' => 'pages.profile.texts.editProfile', 'icon' => 'user-pen'],
        'password' => ['route' => '/profile/password', 'label' => 'pages.profile.texts.editPassword', 'icon' => 'lock'],
        'photo' => ['route' => '/profile/photo', 'label' => 'pages.profile.texts.editPhoto', 'icon' => 'image'],
    ];

    public static function get(): array
    {
        return session('demo.profile', [
            'name' => 'Gabrielly Ribeiro da Silva',
            'email' => 'gabrielly.ribeiro@exemplo.com.br',
            'cpf' => '529.982.247-25',
            'nickname' => 'Gabi',
            'role' => 'Gerente comercial',
            'photo' => portrait('#1f5fe0', 'GR'),
            'visiblePhoto' => true,
            'verified' => true,
        ]);
    }
}
