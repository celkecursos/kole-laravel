@php
    $now = now();
    $questions = [
        [
            'id' => 'p1', 'title' => 'Erro ao rodar "composer install"',
            'text' => 'Aparece "Your requirements could not be resolved". O que pode ser?',
            'author' => ['name' => 'Ana Souza'], 'date' => $now->copy()->subDays(2),
            'attachments' => [['name' => 'erro-composer.png', 'href' => '/docs/components/qa-list']],
            'answers' => [
                ['id' => 'r1', 'text' => 'Confira a versão do PHP com "php -v": o projeto pede a 8.3. Depois rode "composer update".',
                 'author' => ['name' => 'Cesar Szpak'], 'date' => $now->copy()->subDay(), 'instructor' => true],
                ['id' => 'r2', 'text' => 'Era isso mesmo, obrigada!', 'author' => ['name' => 'Ana Souza'], 'date' => $now->copy()->subDay()->addHour()],
            ],
        ],
        ['id' => 'p2', 'title' => 'Posso usar o MySQL no lugar do SQLite?', 'text' => 'No vídeo aparece o SQLite, mas uso o MySQL do XAMPP.',
         'author' => ['name' => 'Bruno Lima'], 'date' => $now->copy()->subHours(3)],
    ];
@endphp
<x-kole::qa-list :questions="$questions" :default-expanded="['p1']" :answer-action="route('examples.echo')" />
