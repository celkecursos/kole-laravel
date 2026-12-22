<?php

use Illuminate\Http\Request;
use Workbench\App\Docs\DemoOrder;
use Workbench\App\Docs\DemoTasks;
use Workbench\App\Docs\DemoKanban;
use Workbench\App\Docs\DemoAssistant;
use Illuminate\Support\Facades\Validator;
use Workbench\App\Docs\DemoProfile;
use Illuminate\Support\Facades\Route;
use Workbench\App\Docs\Catalog;
use Workbench\App\Docs\DemoFinance;
use Celke\Kole\Format;

/*
| The package's documentation site, served by `composer serve` (Orchestra Testbench workbench).
| The same pages as kole-react's demo; each page is a view in workbench/resources/views.
*/

// CSS, JS and fonts straight from the package's resources/ (always the current files, no build)
Route::get('/kole/{path}', function (string $path) {
    $base = realpath(dirname(__DIR__, 2).'/resources');
    $file = realpath($base.'/'.$path);
    abort_unless($file && str_starts_with($file, $base) && is_file($file) && preg_match('/\.(css|js|woff2)$/', $file), 404);

    return response()->file($file, ['Content-Type' => match (pathinfo($file, PATHINFO_EXTENSION)) {
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        default => 'font/woff2',
    }, 'Cache-Control' => 'no-cache']);
})->where('path', '.*');

// the workbench's own CSS and images (copies of kole-react's demo.css/docs.css)
// generated SVGs of the demo pages (portrait() and scene() in app/helpers.php)
Route::get('/workbench-svg/{kind}', function (string $kind) {
    $hex = fn (string $k, string $d) => preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) request($k)) ? request($k) : $d;
    $svg = match ($kind) {
        'portrait' => portrait_svg($hex('c', '#1f5fe0'), mb_substr(preg_replace('/[^\pL]/u', '', (string) request('i')), 0, 2)),
        'scene' => scene_svg($hex('sky', '#1f5fe0'), $hex('ground', '#0b1a36'), $hex('sun', '#ffd27a')),
        default => abort(404),
    };

    return response($svg, 200, ['Content-Type' => 'image/svg+xml', 'Cache-Control' => 'public, max-age=86400']);
})->where('kind', 'portrait|scene');

Route::get('/workbench-assets/{path}', function (string $path) {
    $base = realpath(dirname(__DIR__).'/resources/assets');
    $file = realpath($base.'/'.$path);
    abort_unless($file && str_starts_with($file, $base) && is_file($file), 404);
    // HTML (the test player) goes as text: the layout middleware rewrites HTML responses' content
    if (pathinfo($file, PATHINFO_EXTENSION) === 'html') {
        return response(file_get_contents($file), 200, ['Cache-Control' => 'no-cache', 'Content-Type' => 'text/html; charset=UTF-8']);
    }

    return response()->file($file, ['Cache-Control' => 'no-cache', 'Content-Type' => match (pathinfo($file, PATHINFO_EXTENSION)) {
        'css' => 'text/css; charset=UTF-8',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'js' => 'text/javascript; charset=UTF-8',
        'mp4' => 'video/mp4',
        'vtt' => 'text/vtt; charset=UTF-8',
        'jpg' => 'image/jpeg',
        default => 'application/octet-stream',
    }]);
})->where('path', '.*');

// the browser asks /favicon.ico on its own (JSON, images…): the same Celke logo as kole-react
Route::get('/favicon.ico', fn () => response()->file(dirname(__DIR__).'/resources/assets/favicon.ico', ['Content-Type' => 'image/x-icon']));

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/docs', 'docs.index');
Route::view('/docs/components', 'docs.index')->name('docs.components');

Route::get('/docs/components/{slug}', function (string $slug) {
    abort_unless(Catalog::hasComponentPage($slug), 404);

    return view("docs.components.{$slug}", ['slug' => $slug, 'page' => Catalog::page($slug)]);
})->where('slug', '[a-z0-9-]+');

Route::get('/docs/{guide}', function (string $guide) {
    abort_unless(view()->exists("docs.guides.{$guide}"), 404);

    return view("docs.guides.{$guide}");
})->where('guide', '[a-z0-9-]+');

// forms of the examples: they come back with the values in a toast (nothing is saved)
Route::post('/examples/echo', function (Request $request) {
    $data = $request->except(['_token', '_message', '_detail', '_severity', '_method']);
    // the session key picks the toast severity (config('kole.flash'))
    $key = ['success' => 'sucesso', 'info' => 'info', 'warning' => 'aviso', 'danger' => 'erro'][$request->input('_severity')] ?? 'sucesso';

    return back()->withInput()->with($key, [
        'title' => $request->input('_message', 'Formulário recebido'),
        'detail' => $request->input('_detail') ?? ($data ? json_encode($data, JSON_UNESCAPED_UNICODE) : null),
    ]);
})->name('examples.echo');

// the login demo (kole-react's Login.tsx): any valid email; password 123456 asks for the code, code 123456 signs in
Route::post('/login', function (Request $request) {
    usleep(700 * 1000);
    if (! filter_var((string) $request->input('email'), FILTER_VALIDATE_EMAIL)) {
        return back()->withInput()->withErrors(['login' => t('pages.login.texts.invalidEmail')]);
    }
    if ($request->input('password') === '123456') {
        return back()->withInput()->with('login.code', true);
    }
    if (strlen((string) $request->input('password')) < 4) {
        return back()->withInput()->withErrors(['login' => t('pages.login.texts.wrongEmailPassword')]);
    }

    return redirect('/')->with('sucesso', t('pages.login.texts.welcomeBack'));
})->name('demo.login');

// sign-up, forgot password and new password (kole-react's Access.tsx): same frame as the login; nothing is saved
Route::get('/login/{mode}', fn (string $mode) => view('partials.access', ['mode' => $mode]))
    ->where('mode', 'register|forgot-password|reset-password')->name('demo.access');
Route::post('/login/{mode}', function (Request $request, string $mode) {
    $x = fn (string $k) => t('pages.login.texts.'.$k);
    $required = ['required' => $x('fieldRequired')];
    $rules = ['email' => 'required'];
    if ($mode === 'register') {
        $rules += ['name' => 'required', 'terms' => 'accepted'];
    }
    if ($mode !== 'forgot-password') {
        $rules += ['password' => 'required', 'password_confirmation' => 'required|same:password'];
    }
    $request->validate($rules, [
        'required' => $x('fieldRequired'),
        'terms.accepted' => $x('mustAcceptTerms'),
        'password_confirmation.same' => $x('passwordsDontMatch'),
    ]);
    usleep(600 * 1000);
    if ($mode === 'forgot-password') {
        return back()->with('access.sent', true);
    }

    return redirect('/login')->with('sucesso', $x($mode === 'register' ? 'accountCreated' : 'passwordChanged'));
})->where('mode', 'register|forgot-password|reset-password');

Route::post('/login/code', function (Request $request) {
    usleep(600 * 1000);
    if ($request->input('code') !== '123456') {
        return back()->withErrors(['code' => t('pages.login.texts.wrongCodeCheckApp')]);
    }

    return redirect('/')->with('sucesso', ['title' => t('pages.login.texts.welcomeBack'), 'detail' => $request->boolean('trust_device') ? t('pages.login.texts.deviceWasMarkedTrusted') : null]);
})->name('demo.login.code');

// remote search of the examples (SearchField): variable delay, to show stale answers being discarded
Route::get('/examples/employees', function (Request $request) {
    usleep(random_int(300, 800) * 1000);
    $term = mb_strtolower(trim((string) $request->query('q')));
    $names = ['Ana Pereira', 'Bruno Lima', 'Carla Dias', 'Daniel Moreira', 'Eduarda Martins', 'Fábio Andrade', 'Gabriela Rocha', 'Henrique Alves', 'Isabela Costa', 'João Ribeiro', 'Larissa Gomes', 'Marcelo Nunes'];
    $units = ['TI', 'RH', 'Financeiro', 'Jurídico'];
    $out = [];
    foreach ($names as $i => $name) {
        if ($term !== '' && ! str_contains(mb_strtolower($name), $term)) {
            continue;
        }
        $registration = (2010 + $i).str_pad((string) ($i * 37), 4, '0', STR_PAD_LEFT);
        $unit = tc($units[$i % 4]);
        $out[] = ['id' => $i + 1, 'name' => $name, 'registration' => $registration, 'unit' => $unit, 'detail' => tc('Matrícula').' '.$registration.' · '.$unit];
    }

    return response()->json($out);
})->name('examples.employees');

// customers of the SearchField example
Route::get('/examples/customers', function (Request $request) {
    usleep(400 * 1000);
    $term = mb_strtolower(trim((string) $request->query('q')));
    $all = [[1, 'Mercado Bom Preço', 'Curitiba'], [2, 'Padaria Pão Quente', 'Londrina'], [3, 'Mercearia do Bairro', 'Maringá'], [4, 'Supermercado Central', 'Cascavel']];

    return response()->json(array_values(array_map(
        fn ($c) => ['id' => $c[0], 'name' => $c[1], 'city' => $c[2], 'detail' => $c[2]],
        array_filter($all, fn ($c) => $term === '' || str_contains(mb_strtolower($c[1]), $term)),
    )));
})->name('examples.customers');

// the state's cities (CityField): PR, SP and GO only
Route::get('/examples/cities', function (Request $request) {
    $cities = [
        'PR' => ['Curitiba', 'Londrina', 'Maringá', 'Ponta Grossa', 'Cascavel', 'São José dos Pinhais', 'Foz do Iguaçu', 'Colombo', 'Guarapuava', 'Paranaguá'],
        'SP' => ['São Paulo', 'Campinas', 'Guarulhos', 'São Bernardo do Campo', 'Santos', 'Ribeirão Preto', 'Sorocaba'],
        'GO' => ['Goiânia', 'Aparecida de Goiânia', 'Anápolis', 'Rio Verde', 'Luziânia'],
    ];
    $uf = strtoupper((string) $request->query('uf'));

    return response()->json(array_map(fn ($name, $i) => ['id' => "{$uf}-{$i}", 'name' => $name], $cities[$uf] ?? [], array_keys($cities[$uf] ?? [])));
})->name('examples.cities');

// validation example: Laravel validates, the fields show $errors and old()
Route::post('/examples/validate', function (Request $request) {
    $request->validate(['email' => ['required', 'email']], ['email.required' => 'Informe o e-mail.', 'email.email' => 'Informe um e-mail válido.']);

    return back()->withInput()->with('sucesso', 'E-mail válido.');
})->name('examples.validate');

// /profile: the profile lives in the session; each menu item (edit, password, photo) is its own form
$profileInvalid = fn ($validator) => back()->withErrors($validator)->withInput()
    ->with('aviso', ['title' => t('pages.profile.texts.someFieldsNeedFixing'), 'detail' => t('pages.profile.texts.fieldSReview', ['pending' => count($validator->errors()->keys())])]);

Route::post('/profile/edit', function (Request $request) use ($profileInvalid) {
    $v = Validator::make($request->all(), [
        'name' => ['required'],
        'email' => ['required', 'email'],
        'cpf' => ['required', fn ($attr, $value, $fail) => \Celke\Kole\FieldTypes::isCpf((string) $value) || $fail(tc('Informe um CPF válido.'))],
        'nickname' => ['required'],
    ]);
    if ($v->fails()) {
        return $profileInvalid($v);
    }
    session()->put('demo.profile', [...DemoProfile::get(), ...$request->only('name', 'email', 'cpf', 'nickname')]);

    return back()->with('sucesso', t('pages.profile.texts.profileUpdated'));
})->name('demo.profile.edit');

Route::post('/profile/password', function (Request $request) use ($profileInvalid) {
    $v = Validator::make($request->all(), [
        'current_password' => ['required'],
        'password' => ['required', 'min:8', 'confirmed'],
    ]);
    if ($v->fails()) {
        return $profileInvalid($v);
    }

    return back()->with('sucesso', ['title' => t('pages.profile.texts.passwordChanged'), 'detail' => t('pages.profile.texts.useNewPasswordNext')]);
})->name('demo.profile.password');

Route::post('/profile/photo', function (Request $request) use ($profileInvalid) {
    $v = Validator::make($request->all(), ['photo' => ['nullable', 'image', 'max:2048'], 'visiblePhoto' => ['in:yes,no']]);
    if ($v->fails()) {
        return $profileInvalid($v);
    }
    $profile = DemoProfile::get();
    if ($file = $request->file('photo')) {
        // the demo keeps one photo per session, outside the public folder; /workbench-profile-photo serves it
        $path = $file->storeAs('demo-profile', session()->getId().'.'.$file->extension(), 'local');
        $profile['photo'] = '/workbench-profile-photo?v='.time();
        $profile['photoPath'] = $path;
    }
    $profile['visiblePhoto'] = $request->input('visiblePhoto', 'yes') === 'yes';
    session()->put('demo.profile', $profile);

    return back()->with('sucesso', t('pages.profile.texts.photoUpdated'));
})->name('demo.profile.photo');

Route::get('/workbench-profile-photo', function () {
    $path = DemoProfile::get()['photoPath'] ?? null;
    abort_unless($path && \Illuminate\Support\Facades\Storage::disk('local')->exists($path), 404);

    return response()->file(\Illuminate\Support\Facades\Storage::disk('local')->path($path), ['Cache-Control' => 'private, no-cache']);
});

// /advanced/assistant: the conversations live in the session (Workbench\App\Docs\DemoAssistant)
Route::post('/advanced/assistant/send', function (Request $request) {
    $chats = DemoAssistant::chats();
    $text = trim((string) $request->input('message'));
    $files = array_map(fn ($f) => ['name' => $f->getClientOriginalName(), 'size' => $f->getSize()], array_filter((array) $request->file('files', [])));
    if ($text === '' && ! $files) {
        return back();
    }
    $tools = array_values(array_intersect((array) $request->input('tools', []), ['docs', 'web']));
    $now = now()->toIso8601String();
    $id = (int) (microtime(true) * 1000);
    $messages = [
        ['id' => $id, 'author' => 'user', 'text' => $text, 'files' => $files, 'tools' => $tools, 'time' => $now],
        ['id' => $id + 1, 'author' => 'assistant', 'answer' => DemoAssistant::answerTo($text, $files), 'time' => $now, 'fresh' => true],
    ];
    $chatId = $request->input('chat');
    $index = collect($chats)->search(fn ($c) => $c['id'] === $chatId);
    if ($index === false) {
        // new conversation: the title comes from the first question (the app can ask the AI for a title)
        $chatId = 'c'.$id;
        $title = $text !== '' ? (mb_strlen($text) > 42 ? mb_substr($text, 0, 40).'…' : $text) : ($files[0]['name'] ?? tc('Nova conversa'));
        array_unshift($chats, ['id' => $chatId, 'title' => $title, 'date' => $now, 'messages' => $messages]);
    } else {
        $chats[$index]['date'] = $now;
        $chats[$index]['messages'] = [...$chats[$index]['messages'], ...$messages];
    }
    DemoAssistant::save($chats);

    return redirect('/advanced/assistant?chat='.$chatId);
})->name('demo.assistant.send');

Route::post('/advanced/assistant/message', function (Request $request) {
    $chats = DemoAssistant::chats();
    foreach ($chats as &$c) {
        if ($c['id'] !== $request->input('chat')) {
            continue;
        }
        foreach ($c['messages'] as $i => &$m) {
            if ((string) $m['id'] !== (string) $request->input('message')) {
                continue;
            }
            if ($request->input('do') === 'regenerate') {
                $question = $c['messages'][$i - 1] ?? [];
                $m['answer'] = DemoAssistant::answerTo($question['text'] ?? '', $question['files'] ?? []);
                $m['fresh'] = true;
                unset($m['rating']);
            } else {
                $rating = $request->input('do') === 'good' ? 'good' : 'bad';
                $m['rating'] = ($m['rating'] ?? null) === $rating ? null : $rating;
                if ($m['rating']) {
                    session()->flash('sucesso', ['title' => t('pages.assistant.texts.thanksFeedback'),
                        'detail' => $rating === 'good' ? t('pages.assistant.texts.helpsImproveAnswers') : t('pages.assistant.texts.wellUseImprove')]);
                }
            }
        }
    }
    unset($c, $m);
    DemoAssistant::save($chats);

    return back();
})->name('demo.assistant.message');

// the history's menu (chat-list `action`): rename, pin and delete
Route::post('/advanced/assistant/list', function (Request $request) {
    $chats = DemoAssistant::chats();
    $id = (string) $request->input('id');
    $chats = match ($request->input('action')) {
        'delete' => array_filter($chats, fn ($c) => $c['id'] !== $id),
        'rename' => array_map(fn ($c) => $c['id'] === $id ? ['title' => (string) $request->input('title')] + $c : $c, $chats),
        'pin' => array_map(fn ($c) => $c['id'] === $id ? ['pinned' => $request->boolean('pinned')] + $c : $c, $chats),
        default => $chats,
    };
    DemoAssistant::save($chats);

    return response()->json(['ok' => true]);
})->name('demo.assistant.list');

// /apps/kanban: boards in the session (Workbench\App\Docs\DemoKanban); the kanban's actions POST JSON here
Route::get('/apps/kanban/{id}', fn (string $id) => view('pages.apps.kanban-board', ['id' => $id]))->where('id', '[a-z0-9-]+')->name('demo.kanban.board');

Route::post('/apps/kanban', function (Request $request) {
    $request->validate(['name' => ['required']], ['name.required' => tc('Informe o nome do quadro.')]);
    $basic = $request->input('template', 'basico') === 'basico';
    $board = [
        'id' => DemoKanban::newId('quadro'), 'name' => trim($request->input('name')), 'description' => trim((string) $request->input('description')),
        'color' => $request->input('color', 'primary'), 'favorite' => false, 'updated' => now()->toIso8601String(), 'members' => ['ana'],
        'doneColumn' => $basic ? 'feito' : null,
        'columns' => $basic ? [
            ['id' => DemoKanban::newId('col'), 'title' => t('pages.kanban.texts.do'), 'color' => 'neutral', 'items' => []],
            ['id' => DemoKanban::newId('col'), 'title' => t('pages.kanban.texts.progress'), 'color' => 'info', 'items' => []],
            ['id' => 'feito', 'title' => t('pages.kanban.texts.done2'), 'color' => 'success', 'items' => []],
        ] : [],
    ];
    DemoKanban::save([$board, ...DemoKanban::boards()]);

    return redirect('/apps/kanban/'.$board['id']);
})->name('demo.kanban.create');

Route::post('/apps/kanban/{id}/favorite', function (string $id) {
    DemoKanban::save(array_map(fn ($b) => $b['id'] === $id ? ['favorite' => ! $b['favorite']] + $b : $b, DemoKanban::boards()));

    return back();
})->name('demo.kanban.favorite');

// dragging: the new order of every column's cards (and of the columns)
Route::post('/apps/kanban/{id}/reorder', function (Request $request, string $id) {
    DemoKanban::update($id, function ($b) use ($request) {
        $all = collect($b['columns'])->flatMap(fn ($c) => $c['items'])->keyBy('id');
        $byId = collect($b['columns'])->keyBy('id');
        $columns = [];
        foreach ((array) $request->input('columns', []) as $c) {
            if (! isset($byId[$c['id']])) {
                continue;
            }
            $columns[] = ['items' => array_values(array_filter(array_map(fn ($i) => $all[$i] ?? null, (array) ($c['items'] ?? []))))] + $byId[$c['id']];
        }

        return ['columns' => $columns ?: $b['columns']] + $b;
    });

    return response()->json(['ok' => true]);
})->name('demo.kanban.reorder');

Route::post('/apps/kanban/{id}/cards', function (Request $request, string $id) {
    DemoKanban::update($id, fn ($b) => ['columns' => array_map(fn ($c) => $c['id'] === $request->input('column')
        ? ['items' => [...$c['items'], ['id' => DemoKanban::newId('c'), 'title' => trim((string) $request->input('title')), 'tags' => [], 'assignees' => [], 'subtasks' => [], 'comments' => []]]] + $c
        : $c, $b['columns'])] + $b);

    return response()->json(['ok' => true]);
})->name('demo.kanban.cards');

Route::post('/apps/kanban/{id}/columns', function (Request $request, string $id) {
    $col = $request->input('column');
    DemoKanban::update($id, fn ($b) => ['columns' => match ($request->input('action')) {
        'add' => [...$b['columns'], ['id' => DemoKanban::newId('col'), 'title' => trim((string) $request->input('title')), 'items' => []]],
        'rename' => array_map(fn ($c) => $c['id'] === $col ? ['title' => trim((string) $request->input('title'))] + $c : $c, $b['columns']),
        'collapse' => array_map(fn ($c) => $c['id'] === $col ? ['collapsed' => $request->boolean('collapsed')] + $c : $c, $b['columns']),
        'delete' => array_values(array_filter($b['columns'], fn ($c) => $c['id'] !== $col)),
        'limite' => array_map(fn ($c) => $c['id'] === $col ? ['limit' => empty($c['limit']) ? 3 : null] + $c : $c, $b['columns']),
        default => $b['columns'],
    }] + $b);

    return response()->json(['ok' => true]);
})->name('demo.kanban.columns');

// the card's form: save, or add/remove a subtask, or comment (it stays open)
Route::post('/apps/kanban/{id}/card', function (Request $request, string $id) {
    $request->validate(['title' => ['required']], ['title.required' => tc('Informe o título do cartão.')]);
    $cardId = $request->input('id') ?: DemoKanban::newId('c');
    $board = DemoKanban::find($id);
    $old = collect($board['columns'])->flatMap(fn ($c) => $c['items'])->firstWhere('id', $cardId) ?? ['comments' => []];
    $subtasks = [];
    foreach ((array) $request->input('subtasks', []) as $sid => $s) {
        if ($sid !== $request->input('remove_subtask')) {
            $subtasks[] = ['id' => (string) $sid, 'text' => $s['text'] ?? '', 'done' => ! empty($s['done'])];
        }
    }
    if ($request->filled('add_subtask') && trim((string) $request->input('new_subtask')) !== '') {
        $subtasks[] = ['id' => DemoKanban::newId('s'), 'text' => trim($request->input('new_subtask')), 'done' => false];
    }
    $comments = $old['comments'];
    if ($request->filled('add_comment') && trim((string) $request->input('comment')) !== '') {
        $comments[] = ['author' => 'ana', 'text' => trim($request->input('comment')), 'when' => now()->toIso8601String()];
    }
    $card = ['id' => $cardId, 'title' => trim($request->input('title')), 'description' => $request->input('description') ?: null, 'priority' => $request->input('priority') ?: null,
        'due' => $request->input('due') ?: null, 'assignees' => array_values((array) $request->input('assignees', [])), 'tags' => array_values((array) $request->input('tags', [])),
        'attachments' => (int) $request->input('attachments') ?: null, 'subtasks' => $subtasks, 'comments' => $comments] + $old;
    $target = $request->input('column');
    DemoKanban::update($id, function ($b) use ($card, $target) {
        $from = collect($b['columns'])->first(fn ($c) => collect($c['items'])->contains('id', $card['id']));
        $b['columns'] = array_map(function ($c) use ($card, $target, $from) {
            if ($from && $from['id'] === $target && $c['id'] === $target) {
                // in the same column, it stays in place
                $c['items'] = array_map(fn ($i) => $i['id'] === $card['id'] ? $card : $i, $c['items']);

                return $c;
            }
            $c['items'] = array_values(array_filter($c['items'], fn ($i) => $i['id'] !== $card['id']));
            if ($c['id'] === $target) {
                $c['items'][] = $card;
            }

            return $c;
        }, $b['columns']);

        return $b;
    });
    if (! $request->filled('save')) {
        return redirect('/apps/kanban/'.$id.'?card='.$cardId);
    }

    return redirect('/apps/kanban/'.$id)->with('sucesso', $request->input('id') ? t('pages.kanban.texts.cardSaved') : t('pages.kanban.texts.cardCreated'));
})->name('demo.kanban.card');

Route::delete('/apps/kanban/{id}/card/{card}', function (string $id, string $card) {
    DemoKanban::update($id, fn ($b) => ['columns' => array_map(fn ($c) => ['items' => array_values(array_filter($c['items'], fn ($i) => $i['id'] !== $card))] + $c, $b['columns'])] + $b);

    return redirect('/apps/kanban/'.$id)->with('sucesso', t('pages.kanban.texts.cardDeleted'));
})->name('demo.kanban.card.delete');

// /apps/tasks: the tasks live in the session (Workbench\App\Docs\DemoTasks)
Route::post('/apps/tasks/add', function (Request $request) {
    $title = trim((string) $request->input('title'));
    $view = (string) $request->input('view', 'meu-dia');
    if ($title !== '') {
        [$kind, $id] = array_pad(explode(':', $view, 2), 2, null);
        DemoTasks::save([['id' => DemoKanban::newId('t'), 'title' => $title, 'status' => 'open', 'priority' => 'medium', 'tagIds' => $kind === 'tag' ? [$id] : [],
            'list' => $kind === 'list' ? $id : null, 'myDay' => $kind === 'meu-dia', 'ownerId' => 'ana', 'description' => null, 'dueDate' => null,
            'createdAt' => now()->toIso8601String()], ...DemoTasks::all()]);
        session()->flash('sucesso', t('pages.tasks.texts.taskCreated'));
    }

    return back();
})->name('demo.tasks.add');

Route::post('/apps/tasks/complete', function (Request $request) {
    DemoTasks::save(array_map(fn ($t) => $t['id'] === $request->input('id') ? ['status' => $request->boolean('done') ? 'done' : 'open'] + $t : $t, DemoTasks::all()));

    return response()->json(['ok' => true]);
})->name('demo.tasks.complete');

// dragging: the new order of the visible tasks (the others keep their places)
Route::post('/apps/tasks/reorder', function (Request $request) {
    $order = (array) ($request->input('columns.0.items') ?? $request->input('order', []));
    $tasks = collect(DemoTasks::all());
    $moved = $tasks->whereIn('id', $order)->keyBy('id');
    $queue = array_values(array_filter(array_map(fn ($id) => $moved[$id] ?? null, $order)));
    DemoTasks::save($tasks->map(fn ($t) => isset($moved[$t['id']]) ? array_shift($queue) : $t)->all());

    return response()->json(['ok' => true]);
})->name('demo.tasks.reorder');

Route::post('/apps/tasks/save', function (Request $request) {
    $request->validate(['title' => ['required']], ['title.required' => tc('Informe o título da tarefa.')]);
    $id = $request->input('id') ?: DemoKanban::newId('t');
    $old = collect(DemoTasks::all())->firstWhere('id', $id) ?? ['createdAt' => now()->toIso8601String(), 'subtasks' => null];
    $task = ['id' => $id, 'title' => trim($request->input('title')), 'description' => $request->input('description') ?: null,
        'status' => $request->input('status_to') ?: $request->input('status', 'open'), 'priority' => $request->input('priority') ?: null,
        'dueDate' => $request->input('dueDate') ?: null, 'ownerId' => $request->input('ownerId') ?: null, 'list' => $request->input('list') ?: null,
        'tagIds' => array_values((array) $request->input('tagIds', [])), 'myDay' => $request->boolean('myDay')] + $old;
    $tasks = DemoTasks::all();
    DemoTasks::save(collect($tasks)->contains('id', $id) ? array_map(fn ($t) => $t['id'] === $id ? $task : $t, $tasks) : [$task, ...$tasks]);

    return redirect($request->input('back', '/apps/tasks'))->with('sucesso', $request->input('id') ? t('pages.tasks.texts.taskSaved') : t('pages.tasks.texts.taskCreated'));
})->name('demo.tasks.save');

Route::delete('/apps/tasks/{id}', function (Request $request, string $id) {
    DemoTasks::save(array_filter(DemoTasks::all(), fn ($t) => $t['id'] !== $id));

    return redirect($request->input('back', '/apps/tasks'))->with('sucesso', t('pages.tasks.texts.taskDeleted'));
})->name('demo.tasks.delete');

// /site/contact: the template's form (the app would send the message)
Route::post('/site/contact', fn () => back()->with('demo.contact.sent', true))->name('demo.site.contact');

// /site/free-material: name, e-mail and consent (the app would add the lead and send the material)
Route::post('/site/free-material', function (Request $request) {
    $required = t('pages.siteCourses.texts.fieldRequired');
    $request->validate(['name' => 'required|string', 'email' => 'required|string', 'consent' => 'accepted'], [
        'name.required' => $required, 'email.required' => $required, 'consent.accepted' => t('pages.siteCourses.texts.consentRequired'),
    ]);

    return back()->with('demo.material.sent', true);
})->name('demo.site.material');

// /orders/new: each menu item is its own form; the draft stays in the session (Workbench\App\Docs\DemoOrder)
Route::post('/orders/new/items/add', function (Request $request) {
    $draft = DemoOrder::draft();
    $product = DemoOrder::PRODUCTS[$request->input('product')] ?? null;
    $quantity = (int) $request->input('quantity');
    if (! $product || $quantity < 1) {
        return back()->withInput()->with('aviso', t('pages.newOrder.texts.chooseProductQuantity'));
    }
    $price = $request->filled('price') ? (float) $request->input('price') : $product[1];
    $draft['items'][] = ['id' => (int) (microtime(true) * 1000), 'product' => $product[0], 'quantity' => $quantity, 'price' => $price];
    DemoOrder::save($draft);

    return back();
})->name('demo.order.items.add');

Route::delete('/orders/new/items/{id}', function (int $id) {
    $draft = DemoOrder::draft();
    $draft['items'] = array_values(array_filter($draft['items'], fn ($i) => $i['id'] !== $id));
    DemoOrder::save($draft);

    return back();
})->name('demo.order.items.remove');

Route::post('/orders/new/{form}', function (Request $request, string $form) {
    $fields = [
        'customer' => ['personType', 'document', 'customer', 'email', 'phone', 'cep', 'uf', 'city', 'street', 'number', 'complement', 'district'],
        'items' => ['discount', 'shipping'],
        'payment' => ['payment', 'installments', 'due', 'paid', 'orderDate', 'delivery', 'time', 'carrier', 'notes'],
    ][$form];
    $draft = DemoOrder::draft();
    foreach ($fields as $f) {
        $draft[$f] = $f === 'paid' ? $request->boolean('paid') : $request->input($f);
    }
    DemoOrder::save($draft);
    session()->put('demo.order.attempted', true);
    $errors = DemoOrder::errors($draft)[$form];
    if ($errors) {
        return back()->withErrors($errors)->withInput()
            ->with('aviso', ['title' => t('pages.newOrder.texts.someFieldsNeedFixing'), 'detail' => t('pages.newOrder.texts.fieldSReview', ['pending' => count($errors)])]);
    }

    return back()->with('sucesso', ['title' => t('pages.newOrder.texts.saved', ['label' => t(DemoOrder::FORMS[$form]['label'])]), 'detail' => $draft['customer'] ?: null]);
})->where('form', 'customer|items|payment')->name('demo.order.save');

// /tables/*: deleting and restoring rows (kept in the session)
Route::delete('/tables/{table}/{id}', function (string $table, int $id) {
    session()->put('demo.tables.'.$table, array_values(array_unique([...session('demo.tables.'.$table, []), $id])));

    return back()->with('sucesso', t('pages.tables.texts.recordDeleted'));
})->where('table', 'categories|payments|states|cities|buttons')->name('demo.tables.destroy');

Route::post('/tables/{table}/restore', function (string $table) {
    session()->forget('demo.tables.'.$table);

    return back();
})->where('table', 'categories|payments|states|cities|buttons')->name('demo.tables.restore');

// rating example with `action`: the "server" takes a moment and answers with the toast's text
Route::post('/examples/rating', function (Request $request) {
    usleep(1200000);
    $v = (int) $request->input('value');

    return response()->json(['message' => ['title' => 'Nota enviada', 'detail' => "{$v} de 5"]]);
})->name('examples.rating');

// /orders: deleting an order (the demo keeps the deleted ids in the session)
Route::delete('/orders/{id}', function (int $id) {
    $order = collect(\Workbench\App\Docs\DemoData::orders())->firstWhere('id', $id);
    abort_unless($order, 404);
    session()->put('demo.orders.deleted', array_values(array_unique([...session('demo.orders.deleted', []), $id])));

    return back()->with('sucesso', ['title' => t('pages.orders.texts.orderDeleted'), 'detail' => $order['number']]);
})->name('demo.orders.destroy');

// /solutions/finance: the finance solution (Workbench\App\Docs\DemoFinance keeps what changes in the session)
Route::get('/solutions/finance/space/{space}', function (string $space) {
    DemoFinance::setSpace($space);
    // the same screen in the other space (filters and editor stay behind: accounts and categories are different)
    $back = (string) parse_url(url()->previous(), PHP_URL_PATH);

    return redirect(str_starts_with($back, '/solutions/finance') ? $back : '/solutions/finance');
})->name('demo.finance.space');

// marks as paid/received: one transaction (with its toast) or the table's selection
Route::post('/solutions/finance/paid', function (Request $request) {
    $ids = array_values(array_filter((array) $request->input('ids', []), 'is_string'));
    $entries = array_values(array_filter(DemoFinance::entries(), fn ($l) => in_array($l['id'], $ids, true) && ! $l['paid']));
    DemoFinance::checkPaid(array_column($entries, 'id'));
    $card = DemoFinance::account($request->input('card'));
    if ($card && count($entries) === 1) {
        $toast = ['title' => t('pages.finAccounts.texts.statementPaid'), 'detail' => tc($card['name']).' · '.Format::currency($entries[0]['value'])];
    } elseif ($request->boolean('bulk')) {
        $n = count($entries);
        $toast = $n.' '.($n === 1 ? tc('lançamento baixado') : tc('lançamentos baixados'));
    } else {
        $l = $entries[0] ?? null;
        $toast = $l ? ['title' => $l['type'] === 'income' ? t('pages.finOverview.texts.receiptRecorded') : t('pages.finOverview.texts.paymentRecorded'), 'detail' => tc($l['description']).' · '.Format::currency($l['value'])] : null;
    }

    return back()->with('sucesso', $toast);
})->name('demo.finance.paid');

Route::post('/solutions/finance/delete', function (Request $request) {
    $ids = array_values(array_filter((array) $request->input('ids', []), 'is_string'));
    DemoFinance::remove($ids);
    $n = count($ids);

    return back()->with('sucesso', $n.' '.($n === 1 ? tc('lançamento excluído') : tc('lançamentos excluídos')));
})->name('demo.finance.delete');

// the transaction editor (kole-react's TransactionDialog): creates (with installments or repeating) or saves
Route::post('/solutions/finance/entry', function (Request $request) {
    $existing = DemoFinance::find($request->input('id'));
    $next = ! $existing;
    $type = in_array($request->input('type'), ['expense', 'income', 'transfer'], true) ? $request->input('type') : 'expense';
    if ($existing && ! empty($existing['installment'])) {
        $type = $existing['type'];
    }
    $space = $existing['space'] ?? DemoFinance::space();
    $value = (float) (Format::parseCurrency($request->input('value')) ?? 0);
    $repeat = $next && in_array($request->input('repeat'), ['installments', 'fixed'], true) ? $request->input('repeat') : 'none';
    $times = (string) $request->input('times', '2');
    $l = [
        'id' => $existing['id'] ?? DemoFinance::newId(),
        'space' => $space,
        'type' => $type,
        'description' => trim((string) $request->input('description')),
        'value' => $value,
        'date' => (string) $request->input('date'),
        'paid' => $request->boolean('paid'),
        'account' => (string) $request->input('account'),
    ] + array_intersect_key($existing ?? [], array_flip(['installment', 'recurring']));
    if ($type === 'transfer') {
        $l['targetAccount'] = $request->input('targetAccount') ?: null;
    } else {
        $l['category'] = $request->input('category') ?: null;
        if ($space === 'business') {
            $l['contact'] = $request->input('contact') ?: null;
            $l['costCenter'] = $request->input('costCenter') ?: null;
        }
    }
    if (trim((string) $request->input('note')) !== '') {
        $l['note'] = (string) $request->input('note');
    }
    $l = array_filter($l, fn ($v) => $v !== null);

    $errors = array_filter([
        'description' => $l['description'] === '' ? t('pages.finance.texts.enterDescription') : null,
        'value' => ! ($value > 0) ? tc('Informe o valor') : null,
        'date' => ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $l['date']) ? tc('Informe a data') : null,
        'category' => $type !== 'transfer' && empty($l['category']) ? tc('Escolha a categoria') : null,
        'targetAccount' => $type === 'transfer' && (empty($l['targetAccount']) || $l['targetAccount'] === $l['account']) ? tc('Escolha outra conta') : null,
        'times' => $repeat !== 'none' && ((int) $times < 2 || (int) $times > 60) ? tc('De 2 a 60') : null,
    ]);
    if ($errors) {
        return back()->withErrors($errors)->withInput();
    }

    $list = [$l];
    if ($repeat !== 'none') {
        $n = max(2, min(60, (int) $times));
        $values = $repeat === 'installments' ? DemoFinance::splitInstallments($value, $n) : array_fill(0, $n, $value);
        $d0 = DemoFinance::date($l['date']);
        $list = [];
        foreach ($values as $i => $v) {
            $month = $d0->day(1)->addMonthsNoOverflow($i);
            $item = ['id' => $i === 0 ? $l['id'] : DemoFinance::newId(), 'value' => $v, 'date' => $month->setDay(min($d0->day, $month->daysInMonth))->toDateString(),
                // only the first one can already be paid
                'paid' => $i === 0 ? $l['paid'] : false] + $l;
            unset($item['installment'], $item['recurring']);
            if ($repeat === 'installments') {
                $item['installment'] = ['number' => $i + 1, 'total' => $n];
            } else {
                $item['recurring'] = true;
            }
            $list[] = $item;
        }
    }
    DemoFinance::save($list);
    $title = $next ? (count($list) > 1 ? t('pages.finance.texts.transactionsCreated', ['n' => count($list)]) : t('pages.finance.texts.transactionCreated')) : t('pages.finance.texts.transactionSaved');

    return redirect($request->input('back', '/solutions/finance'))->with('sucesso', ['title' => $title, 'detail' => tc($l['description'])]);
})->name('demo.finance.entry');

Route::delete('/solutions/finance/entry/{id}', function (Request $request, string $id) {
    $l = DemoFinance::find($id);
    DemoFinance::remove([$id]);

    return redirect($request->input('back', '/solutions/finance'))->with('sucesso', ['title' => t('pages.finance.texts.transactionDeleted'), 'detail' => tc($l['description'] ?? '')]);
})->name('demo.finance.entry.delete');

// the report as a spreadsheet (BOM: Excel opens the accents correctly)
Route::get('/solutions/finance/reports/export', function () {
    $space = DemoFinance::space();
    ['months' => $months, 'rows' => $rows, 'total' => $total] = DemoFinance::report($space, DemoFinance::period());
    $csv = fn ($v, $l) => $l['type'] === 'percentual' ? Format::percent($v) : Format::currency($v, noSymbol: true);
    $lines = [implode(';', [tc('Linha'), ...array_map(fn ($m) => DemoFinance::shortMonth($m, true), $months), tc('Total')])];
    foreach ($rows as $l) {
        foreach ([$l, ...($l['children'] ?? [])] as $r) {
            $name = ($r['type'] === 'item' ? '   ' : '').(! empty($r['sign']) ? $r['sign'].' ' : '').$r['label'];
            $lines[] = implode(';', array_map(fn ($c) => '"'.$c.'"', [$name, ...array_map(fn ($v) => $csv($v, $r), $r['values']), $csv($total($r), $r)]));
        }
    }
    $file = ($space === 'business' ? 'dre' : 'resumo-por-categoria').'-'.substr($months[0], 0, 7).'-a-'.substr(end($months), 0, 7).'.csv';

    return response("\u{FEFF}".implode("\r\n", $lines), 200, ['Content-Type' => 'text/csv; charset=utf-8', 'Content-Disposition' => 'attachment; filename="'.$file.'"']);
})->name('demo.finance.export');

// budget per category (the menu's small form)
Route::post('/solutions/finance/budget', function (Request $request) {
    $c = DemoFinance::category($request->input('category'));
    $value = Format::parseCurrency($request->input('value'));
    if (! $c || $value === null || $value < 0) {
        return back();
    }
    DemoFinance::setBudget($c['id'], $value);

    return back()->with('sucesso', ['title' => t('pages.finBudget.texts.budgetUpdated'), 'detail' => t('pages.finBudget.texts.perMonth', ['name' => $c['name'], 'value' => Format::currency($value)])]);
})->name('demo.finance.budget');

// goals: create/edit (dialog), save money (menu) and delete
Route::post('/solutions/finance/goal', function (Request $request) {
    $existing = collect(DemoFinance::goals())->firstWhere('id', $request->input('id'));
    $goal = [
        'id' => $existing['id'] ?? DemoFinance::newId(),
        'space' => $existing['space'] ?? DemoFinance::space(),
        'name' => trim((string) $request->input('name')),
        'icon' => (string) $request->input('icon', 'piggy-bank'),
        'color' => (string) $request->input('color', 'success'),
        'target' => (float) (Format::parseCurrency($request->input('target')) ?? 0),
        'saved' => (float) (Format::parseCurrency($request->input('saved')) ?? 0),
        'due' => (string) $request->input('due'),
    ];
    $errors = array_filter([
        'name' => $goal['name'] === '' ? tc('Dê um nome à meta') : null,
        'target' => ! ($goal['target'] > 0) ? tc('Informe o valor') : null,
        'due' => ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $goal['due']) || $goal['due'] <= DemoFinance::day(0) ? tc('Escolha uma data futura') : null,
    ]);
    if ($errors) {
        return back()->withErrors($errors)->withInput();
    }
    DemoFinance::saveGoal($goal);

    return redirect('/solutions/finance/goals')->with('sucesso', ['title' => $existing ? t('pages.finGoals.texts.goalSaved') : t('pages.finGoals.texts.goalCreated'), 'detail' => tc($goal['name'])]);
})->name('demo.finance.goal');

Route::post('/solutions/finance/goal/{id}/save', function (Request $request, string $id) {
    $goal = collect(DemoFinance::goals())->firstWhere('id', $id);
    $value = Format::parseCurrency($request->input('value'));
    if (! $goal || ! $value) {
        return back();
    }
    DemoFinance::saveGoal(['saved' => DemoFinance::sum([$goal['saved'], $value])] + $goal);

    return back()->with('sucesso', ['title' => t('pages.finGoals.texts.amountSaved'), 'detail' => t('pages.finGoals.texts.into', ['value' => Format::currency($value), 'name' => $goal['name']])]);
})->name('demo.finance.goal.save');

Route::delete('/solutions/finance/goal/{id}', function (string $id) {
    $goal = collect(DemoFinance::goals())->firstWhere('id', $id);
    DemoFinance::deleteGoal($id);

    return redirect('/solutions/finance/goals')->with('sucesso', ['title' => t('pages.finGoals.texts.goalDeleted'), 'detail' => tc($goal['name'] ?? '')]);
})->name('demo.finance.goal.delete');

// demo pages (Pages, Tables / Form, UI Elements…): /ui/alerts → views/pages/ui/alerts.blade.php
// the CLMS solution's actions (routes/clms.php)
require __DIR__.'/clms.php';

// the Concursos solution's actions (routes/exams.php)
require __DIR__.'/exams.php';

Route::get('/{path}', function (string $path) {
    $view = Catalog::pageView('/'.$path);
    abort_unless($view !== null, 404);

    return view($view);
})->where('path', '(profile|orders|tables|ui|advanced|apps|site|error|login|fields|utilities|solutions)(/[a-z0-9-/]+)?');
