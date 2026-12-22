<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Workbench\App\Docs\DemoExams as E;

/*
| The Concursos solution (kole-react demo/pages/solutions/exams): what changes goes to the session
| (Workbench\App\Docs\DemoExams) and the page comes back with a notice, as a real app would do.
*/

$x = fn (string $k, array $v = []) => E::x($k, $v);
$base = E::BASE;

// ---------- candidate ----------

// "Cadastrar concurso": the role search (SearchField asks ?q=)
Route::get("$base/roles/search", function (Request $request) {
    $q = (string) $request->input('q', '');
    $names = [...E::state('extraRoles'), ...array_map(fn ($k) => E::x($k), E::ROLE_CATEGORIES)];

    return array_values(array_map(fn ($n) => ['value' => $n, 'label' => $n], array_filter($names, fn ($n) => E::matches($n, $q))));
})->name('demo.exams.roles');

Route::post("$base/my-exams", function (Request $request) use ($x, $base) {
    $request->validate(['role' => 'required|string'], ['role.required' => $x('chooseRole')]);
    $name = (string) $request->input('role');
    $key = collect(E::ROLE_CATEGORIES)->first(fn ($k) => E::x($k) === $name) ?? $name;
    E::set(['myExams' => [['id' => E::nextId('n'), 'role' => $key, 'exam' => E::TENDER], ...E::state('myExams')]]);

    return redirect("$base/answers")->with('sucesso', ['title' => $x('examRegistered'), 'detail' => $name]);
});

// the "+" dialog: a new role, already chosen in the search
Route::post("$base/roles", function (Request $request) use ($x) {
    $request->validateWithBag('role', ['name' => 'required|string|max:120'], ['name.required' => $x('fieldRequired')]);
    $name = trim((string) $request->input('name'));
    E::set(['extraRoles' => [$name, ...array_values(array_diff(E::state('extraRoles'), [$name]))]]);

    return back()->with('exams.role', $name)->with('sucesso', ['title' => $x('roleCreated'), 'detail' => $name]);
});

Route::post("$base/answers", function (Request $request) use ($x) {
    $total = E::questionsTotal(E::state('modules'));
    // the "Informação básica" panel only shows read data: the answer sheet stays as it is
    if ($request->input('section') === 'info') {
        $filled = count(array_filter(E::state('answers')));

        return back()->with('sucesso', ['title' => $x('answersSaved'), 'detail' => $x('answeredOf', ['n' => $filled, 'total' => $total])]);
    }
    $answers = [];
    foreach ((array) $request->input('q', []) as $n => $v) {
        if (is_numeric($n) && $n >= 1 && $n <= $total && in_array($v, ['A', 'B', 'C', 'D', 'E'], true)) {
            $answers[(int) $n] = $v;
        }
    }
    E::set(['answers' => $answers]);

    return back()->with('sucesso', ['title' => $x('answersSaved'), 'detail' => $x('answeredOf', ['n' => count($answers), 'total' => $total])]);
});

// ranking: the plan simulated (Free · Basic · Premium)
Route::post("$base/plan", function (Request $request) {
    if (in_array($request->input('plan'), ['free', 'basic', 'premium'], true)) {
        E::set(['plan' => $request->input('plan')]);
    }

    return back();
});

Route::post("$base/report", fn () => back()->with('sucesso', ['title' => E::x('reported'), 'detail' => E::x('reportedText')]));

// ---------- flashcards ----------

Route::post("$base/flashcards/favorite", function (Request $request) use ($x) {
    $deck = collect(E::PUBLIC_DECKS)->firstWhere('id', $request->input('deck'));
    if (! $deck) {
        return back();
    }
    $favorites = E::state('favorites');
    $on = ! in_array($deck['id'], $favorites, true);
    E::set(['favorites' => $on ? [...$favorites, $deck['id']] : array_values(array_diff($favorites, [$deck['id']]))]);

    return back()->with('sucesso', ['title' => $on ? $x('favorited') : $x('unfavorited'), 'detail' => $x($deck['title'])]);
});

// an answer (Errei · Difícil · Bom · Fácil): the next card comes
Route::post("$base/flashcards/study", function () {
    E::set(['studied' => E::state('studied') + 1]);

    return back();
});

Route::post("$base/flashcards/restart", function () {
    E::set(['studied' => 0]);

    return back();
});

Route::post("$base/flashcards/remove", fn () => back()->with('sucesso', E::x('cardRemoved')));

// ---------- account ----------

Route::post("$base/club/redeem", function (Request $request) use ($x) {
    $price = collect(E::PRICES)->firstWhere('id', $request->input('price'));
    if (! $price || E::state('points') < $price['cost']) {
        return back();
    }
    // another plan already active: choose between recovering its points or queueing the new one
    if ($price['role'] !== E::ACTIVE_GRANT['role']) {
        $request->validateWithBag('swap'.$price['id'], ['choice' => 'required|in:recover,keep'], ['choice.required' => $x('fieldRequired')]);
    }
    E::set(['points' => E::state('points') - $price['cost']]);

    return back()->with('sucesso', ['title' => $x('redeemed'), 'detail' => $price['role'].' · '.$x('daysN', ['n' => $price['days']])]);
});

// ---------- role manager ----------

// removes a stage, an exam or a booklet ("s1", "s1/e1" or "s1/e1/b2")
Route::post("$base/manager/remove", function (Request $request) use ($x) {
    [$s, $e, $b] = explode('/', (string) $request->input('path')) + [null, null, null];
    $stages = E::state('stages');
    $name = null;
    foreach ($stages as $si => $stage) {
        if ($stage['id'] !== $s) {
            continue;
        }
        if (! $e) {
            $name = $x($stage['name']);
            array_splice($stages, $si, 1);
            break;
        }
        foreach ($stage['exams'] as $ei => $exam) {
            if ($exam['id'] !== $e) {
                continue;
            }
            if (! $b) {
                $name = $x($exam['name']);
                array_splice($stages[$si]['exams'], $ei, 1);
                break 2;
            }
            foreach ($exam['booklets'] as $bi => $booklet) {
                if ($booklet['id'] === $b) {
                    $name = $x($booklet['name']);
                    array_splice($stages[$si]['exams'][$ei]['booklets'], $bi, 1);
                    break 3;
                }
            }
        }
    }
    if ($name === null) {
        return back();
    }
    E::set(['stages' => $stages]);

    return back()->with('sucesso', ['title' => $x('deleted'), 'detail' => $name]);
});

Route::post("$base/manager/mode", function (Request $request) {
    if (in_array($request->input('mode'), ['whole', 'subject', 'block'], true)) {
        E::set(['mode' => $request->input('mode')]);
    }

    return back();
});

Route::post("$base/manager/whole", fn () => back()->withInput()->with('sucesso', ['title' => E::x('saved'), 'detail' => E::x('modeWhole')]));

Route::post("$base/manager/groups", function (Request $request) use ($x) {
    $name = trim((string) $request->input('group_name'));
    if ($name === '') {
        return back();
    }
    $cut = $request->filled('group_cut') ? (float) $request->input('group_cut') : null;
    E::set(['groups' => [...E::state('groups'), ['id' => E::nextId('g'), 'name' => $name, 'cut' => $cut]]]);

    return back()->with('sucesso', ['title' => $x('groupAdded'), 'detail' => $name]);
});

Route::post("$base/manager/groups/remove", function (Request $request) use ($x) {
    $group = collect(E::state('groups'))->firstWhere('id', $request->input('group'));
    if (! $group) {
        return back();
    }
    E::set(['groups' => array_values(array_filter(E::state('groups'), fn ($g) => $g['id'] !== $group['id']))]);

    return back()->with('sucesso', ['title' => $x('deleted'), 'detail' => E::label($group['name'], 'group')]);
});

Route::post("$base/manager/modules", function (Request $request) use ($x) {
    $required = $x('fieldRequired');
    $data = $request->validateWithBag('module', [
        'name' => 'required|string|max:120',
        'acronym' => 'nullable|string|max:3',
        'questions' => 'required|integer|min:1',
        'points' => 'required|numeric|min:0',
        'penalty' => 'nullable|numeric|min:0',
        'cut' => 'nullable|numeric|min:0',
        'group' => 'nullable|string',
    ], ['name.required' => $required, 'questions.required' => $required, 'points.required' => $required]);
    $name = trim($data['name']);
    E::set(['modules' => [...E::state('modules'), [
        'id' => E::nextId('m'),
        'name' => $name,
        'acronym' => mb_strtoupper((string) ($data['acronym'] ?? '')),
        'questions' => (int) $data['questions'],
        'points' => (float) $data['points'],
        'penalty' => isset($data['penalty']) ? (float) $data['penalty'] : null,
        'cut' => isset($data['cut']) ? (float) $data['cut'] : null,
        'group' => collect(E::state('groups'))->firstWhere('id', $data['group'] ?? null) ? $data['group'] : null,
    ]]]);

    return back()->with('sucesso', ['title' => $x('moduleAdded'), 'detail' => $name]);
});

Route::post("$base/manager/modules/remove", function (Request $request) use ($x) {
    $module = collect(E::state('modules'))->firstWhere('id', $request->input('module'));
    if (! $module) {
        return back();
    }
    E::set(['modules' => array_values(array_filter(E::state('modules'), fn ($m) => $m['id'] !== $module['id']))]);

    return back()->with('sucesso', ['title' => $x('deleted'), 'detail' => E::label($module['name'], 'mod')]);
});
