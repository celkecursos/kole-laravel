@php
    $roles = [
        ['id' => 'super', 'name' => 'Super admin', 'locked' => true],
        ['id' => 'admin', 'name' => 'Administrador'],
        ['id' => 'suporte', 'name' => 'Suporte'],
        ['id' => 'aluno', 'name' => 'Aluno'],
    ];
    $groups = [
        ['id' => 'usuarios', 'label' => 'Usuários', 'permissions' => [
            ['id' => 'users.view', 'label' => 'Listar e ver', 'description' => 'users.view'],
            ['id' => 'users.create', 'label' => 'Cadastrar', 'description' => 'users.create'],
            ['id' => 'users.edit', 'label' => 'Editar', 'description' => 'users.edit'],
            ['id' => 'users.delete', 'label' => 'Excluir', 'description' => 'users.delete'],
        ]],
        ['id' => 'cursos', 'label' => 'Cursos', 'permissions' => [
            ['id' => 'courses.view', 'label' => 'Listar e ver', 'description' => 'courses.view'],
            ['id' => 'courses.edit', 'label' => 'Cadastrar e editar', 'description' => 'courses.edit'],
        ]],
        ['id' => 'certificados', 'label' => 'Certificados', 'permissions' => [['id' => 'certificates.issue', 'label' => 'Emitir', 'description' => 'certificates.issue']]],
    ];
    $value = [
        'admin' => ['users.view', 'users.create', 'users.edit', 'courses.view', 'courses.edit', 'certificates.issue'],
        'suporte' => ['users.view', 'courses.view'],
        'aluno' => [],
    ];
@endphp
<x-kole::permission-matrix :roles="$roles" :groups="$groups" :value="$value" />
