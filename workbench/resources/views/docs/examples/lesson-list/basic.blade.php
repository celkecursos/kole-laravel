@php
    $modules = [
        ['id' => 'm1', 'title' => 'Introdução ao Laravel', 'lessons' => [
            ['id' => 'a1', 'title' => 'Apresentação do curso', 'duration' => '4 min', 'watched' => true, 'tag' => 'Grátis'],
            ['id' => 'a2', 'title' => 'Requisitos do curso', 'duration' => '6 min', 'watched' => true],
        ]],
        ['id' => 'm2', 'title' => 'Criar sistema de login', 'lessons' => [
            ['id' => 'a3', 'title' => 'Instalar o XAMPP', 'duration' => '9 min', 'watched' => true],
            ['id' => 'a4', 'title' => 'Instalar o Composer', 'duration' => '12 min'],
            ['id' => 'a5', 'title' => 'Instalar o Node.js', 'duration' => '8 min'],
            ['id' => 'a6', 'title' => 'Configurar o VS Code', 'duration' => '11 min'],
        ]],
        ['id' => 'm3', 'title' => 'Integrar o layout', 'lessons' => [['id' => 'a7', 'title' => 'Layout com o kole', 'duration' => '15 min']]],
    ];
@endphp
<div class="demo-narrow">
    {{-- toggle-action: the "mark as watched" button posts lesson + watched (here, the docs' echo route) --}}
    <x-kole::lesson-list :modules="$modules" current="a4" :toggle-action="route('examples.echo')" />
</div>
