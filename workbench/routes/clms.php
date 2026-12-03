<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Workbench\App\Docs\DemoClms as C;

/*
| The CLMS solution (kole-react demo/pages/solutions/clms): what changes goes to the session
| (Workbench\App\Docs\DemoClms) and the page comes back with a notice, as a real app would do.
*/

$x = fn (string $k, array $v = []) => C::x($k, $v);
$base = C::BASE;

// ---------- student area ----------

Route::get("$base/student/course/open/{id}", function (string $id) use ($x, $base) {
    $e = C::enrollment($id);
    if (($e['badge'] ?? null) === 'awaitingPayment') {
        return back()->with('info', ['title' => $x('awaitingPayment'), 'detail' => $x('paymentInfo')]);
    }
    C::set(['courseId' => $e['id']]);

    return redirect("$base/student/course");
})->where('id', '[a-z0-9]+');

Route::get("$base/student/lesson/open/{id}", function (string $id) use ($base) {
    if (in_array($id, C::lessonIds(), true)) {
        C::set(['current' => $id, 'courseId' => 'c1']);
    }

    return redirect("$base/student/lesson");
})->where('id', '[a-z0-9]+');

Route::post("$base/student/status", function (Request $request) use ($x) {
    $e = C::enrollment($request->input('course'));
    $archive = $request->input('status') === 'archived';
    C::set(['status' => [...C::state('status'), $e['id'] => $archive ? 'archived' : 'active']]);

    return back()->with('sucesso', ['title' => $archive ? $x('courseArchived') : $x('courseUnarchived'), 'detail' => C::course($e)]);
});

Route::post("$base/student/watched", function (Request $request) use ($x) {
    $id = (string) $request->input('lesson');
    $on = $request->boolean('watched');
    $watched = array_values(array_filter(C::state('watched'), fn ($w) => $w !== $id));
    if ($on && in_array($id, C::lessonIds(), true)) {
        $watched[] = $id;
    }
    C::set(['watched' => $watched]);

    return back()->with('sucesso', ['title' => $on ? $x('markedWatched') : $x('markedNotWatched'), 'detail' => $x($id)]);
});

// the video ended (kl-video-ended): the lesson counts as watched
Route::post("$base/student/lesson/done", function () use ($x) {
    C::set(['watched' => array_values(array_unique([...C::state('watched'), C::state('current')]))]);

    return back()->with('sucesso', ['title' => $x('lessonDone'), 'detail' => $x('lessonDoneText')]);
});

Route::post("$base/student/restart", function () use ($x) {
    C::set(['watched' => []]);

    return back()->with('sucesso', ['title' => $x('restarted'), 'detail' => C::course(C::enrollment())]);
});

// a question (lesson page dialog or forum's "new question")
Route::post("$base/student/ask", function (Request $request) use ($x, $base) {
    $required = $x('fieldRequired');
    $data = $request->validateWithBag('ask', ['title' => 'required|string|max:200', 'text' => 'required|string|max:5000', 'lesson' => 'nullable|string'], [
        'title.required' => $required, 'text.required' => $required,
    ]);
    $file = $request->file('attachments')[0] ?? null;
    $id = C::ask(trim($data['title']), trim($data['text']), $data['lesson'] ?? null, $file?->getClientOriginalName());
    $toast = ['title' => $x('questionSent'), 'detail' => $x('questionSentText')];
    if ($request->input('from') === 'forum') {
        C::set(['topic' => $id]);

        return redirect("$base/student/forum/topic")->with('sucesso', $toast);
    }

    return back()->with('sucesso', $toast);
});

Route::post("$base/student/answer", function (Request $request) {
    $text = trim((string) $request->input('text'));
    if ($text !== '') {
        C::answer((string) $request->input('question'), $text);
    }

    return back();
});

Route::get("$base/student/forum/open/{id}", function (string $id) use ($base) {
    C::set(['topic' => $id]);

    return redirect("$base/student/forum/topic");
})->where('id', '[a-z0-9]+');

Route::get("$base/student/certificate-data/{id}", function (string $id) use ($base) {
    C::set(['courseId' => $id]);

    return redirect("$base/student/certificate-data");
})->where('id', '[a-z0-9]+');

Route::post("$base/student/certificate-data", function (Request $request) use ($x, $base) {
    $required = $x('fieldRequired');
    $request->validate(['name' => 'required|string', 'cpf' => ['required', 'string', function ($attr, $value, $fail) {
        if (strlen(preg_replace('/\D/', '', $value)) !== 11) {
            $fail(t('pages.clms.texts.fieldRequired'));
        }
    }]], ['name.required' => $required, 'cpf.required' => $required]);
    $e = C::certificateCourse();
    C::set(['issued' => [...C::state('issued'), $e['id'] => '2026-12-02']]);

    return redirect("$base/student/certificates")->with('sucesso', ['title' => $x('certificateIssued'), 'detail' => C::course($e)]);
});

Route::post("$base/student/terms", function (Request $request) use ($x, $base) {
    $request->validate(['accept' => 'accepted'], ['accept.accepted' => $x('mustAccept')]);
    C::set(['termsAccepted' => true]);

    return redirect("$base/student")->with('sucesso', $x('termsAccepted'));
});

// ---------- admin ----------

Route::delete("$base/admin/users/{id}", function (int $id) use ($x) {
    $u = collect(C::users())->firstWhere('id', $id);
    C::set(['removedUsers' => array_values(array_unique([...C::state('removedUsers'), $id]))]);

    return back()->with('sucesso', ['title' => $x('deleted'), 'detail' => $u['name'] ?? '']);
})->whereNumber('id');

Route::get("$base/admin/users/export", function (Request $request) use ($x) {
    $q = trim((string) $request->input('q', ''));
    $list = collect(C::users())
        ->reject(fn ($u) => in_array($u['id'], C::state('removedUsers'), true))
        ->filter(fn ($u) => $q === '' || C::matches($u['name'].' '.$u['email'], $q))
        ->filter(fn ($u) => ! $request->input('role') || $u['role'] === $request->input('role'))
        ->filter(fn ($u) => ! $request->input('status') || $u['status'] === $request->input('status'));
    $rows = [['ID', $x('name'), $x('email'), $x('role'), $x('statusLabel'), $x('createdAt')],
        ...$list->map(fn ($u) => [$u['id'], $u['name'], $u['email'], C::roleName($u['role']), C::statusName($u['status']), C::date($u['created'])])];
    $csv = "\u{FEFF}".implode("\r\n", array_map(fn ($r) => implode(';', array_map(fn ($c) => '"'.str_replace('"', '""', (string) $c).'"', $r)), $rows));

    return response($csv, 200, ['Content-Type' => 'text/csv; charset=utf-8', 'Content-Disposition' => 'attachment; filename="usuarios.csv"']);
});

Route::post("$base/admin/users", function (Request $request) use ($x, $base) {
    $required = $x('fieldRequired');
    $request->validate(['name' => 'required|string', 'email' => 'required|email', 'password' => 'required|confirmed'], [
        'name.required' => $required, 'email.required' => $required, 'password.required' => $required, 'password.confirmed' => $x('passwordsDontMatch'),
    ]);

    return redirect("$base/admin/users")->with('sucesso', ['title' => $x('userCreated'), 'detail' => $request->input('name')]);
});

Route::post("$base/admin/permissions", function (Request $request) use ($x) {
    $before = C::permissions();
    $sent = (array) $request->input('permissions', []);
    $after = [];
    $changes = 0;
    foreach (C::ROLES as $r) {
        if (! empty($r['locked'])) {
            continue;
        }
        $after[$r['id']] = array_values(array_filter((array) ($sent[$r['id']] ?? []), fn ($p) => is_string($p) && $p !== ''));
        $changes += count(array_diff($after[$r['id']], $before[$r['id']] ?? [])) + count(array_diff($before[$r['id']] ?? [], $after[$r['id']]));
    }
    C::set(['permissions' => $after]);

    return back()->with('sucesso', ['title' => $x('saved'), 'detail' => $x('pendingChanges', ['n' => $changes])]);
});

Route::post("$base/admin/course/save", function (Request $request) use ($x) {
    $course = $request->only('name', 'subtitle', 'category', 'status');
    C::set(['adminCourse' => $course]);

    return back()->with('sucesso', ['title' => $x('courseSaved'), 'detail' => $course['name'] ?? '']);
});

Route::post("$base/admin/course/module", function (Request $request) use ($x) {
    $title = trim((string) $request->input('title'));
    if ($title === '') {
        return back();
    }
    C::saveModules([...C::adminModules(), ['id' => C::nextId('m'), 'title' => $title, 'lessons' => []]]);

    return back()->with('sucesso', ['title' => $x('moduleAdded'), 'detail' => $title]);
});

Route::post("$base/admin/course/lesson", function (Request $request) use ($x) {
    $title = trim((string) $request->input('title'));
    $modules = C::adminModules();
    $mi = (int) $request->input('module');
    if ($title === '' || ! isset($modules[$mi])) {
        return back();
    }
    $modules[$mi]['lessons'][] = ['id' => C::nextId('l'), 'title' => $title, 'minutes' => 10, 'video' => false];
    C::saveModules($modules);

    return back()->with('sucesso', ['title' => $x('lessonAdded'), 'detail' => $title]);
});

Route::post("$base/admin/course/remove", function (Request $request) {
    [$mi, $li] = array_map('intval', explode(':', (string) $request->input('lesson')) + [0, 0]);
    $modules = C::adminModules();
    if (isset($modules[$mi]['lessons'][$li])) {
        array_splice($modules[$mi]['lessons'], $li, 1);
        C::saveModules($modules);
    }

    return back();
});

// a module (from → to) or a lesson ("module:index" → "module:index", before that row) changes place
Route::post("$base/admin/course/move", function (Request $request) use ($x) {
    $modules = C::adminModules();
    if ($request->input('type') === 'module') {
        $from = (int) $request->input('from');
        $to = (int) $request->input('to');
        if ($to < 0 || $to >= count($modules) || $to === $from || ! isset($modules[$from])) {
            return back();
        }
        $m = array_splice($modules, $from, 1)[0];
        array_splice($modules, $to, 0, [$m]);
        C::saveModules($modules);

        return back()->with('sucesso', ['title' => $x('moduleMoved'), 'detail' => $m['title']]);
    }
    [$fm, $fl] = array_map('intval', explode(':', (string) $request->input('from')) + [0, 0]);
    [$tm, $tl] = array_map('intval', explode(':', (string) $request->input('to')) + [0, 0]);
    if (! isset($modules[$fm]['lessons'][$fl], $modules[$tm]) || ($fm === $tm && ($tl === $fl || $tl === $fl + 1))) {
        return back();
    }
    $lesson = array_splice($modules[$fm]['lessons'], $fl, 1)[0];
    array_splice($modules[$tm]['lessons'], $fm === $tm && $tl > $fl ? $tl - 1 : $tl, 0, [$lesson]);
    C::saveModules($modules);

    return back()->with('sucesso', ['title' => $x('lessonMoved'), 'detail' => $lesson['title']]);
});

// ---------- email ----------

Route::post("$base/email/machine", function (Request $request) use ($x) {
    $id = (string) $request->input('machine');
    if (! in_array($id, array_column(C::MACHINES, 'id'), true)) {
        return back();
    }
    $on = $request->boolean('on');
    C::set(['machinesOn' => [...C::state('machinesOn'), $id => $on]]);

    return back()->with('sucesso', ['title' => $on ? $x('machineOn') : $x('machineOff'), 'detail' => $x($id)]);
});

// up/down: the new order stays pending ("Save" appears) until it is saved
Route::post("$base/email/sequence/move", function (Request $request) {
    $list = array_column(C::sequence(), 'id');
    $i = (int) $request->input('index');
    $j = $i + ($request->input('dir') === 'up' ? -1 : 1);
    if (isset($list[$i], $list[$j])) {
        [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
        C::set(['seqOrder' => $list, 'seqChanged' => true]);
    }

    return back();
});

Route::post("$base/email/sequence/save", function () use ($x) {
    C::set(['seqChanged' => false]);

    return back()->with('sucesso', $x('orderSaved'));
});

Route::post("$base/email/contacts/import", function (Request $request) use ($x) {
    $machines = array_column(C::MACHINES, 'id');
    $data = $request->validateWithBag('import', [
        'file' => 'required|file',
        'target' => ['required', Illuminate\Validation\Rule::in($machines)],
        'tag' => ['nullable', Illuminate\Validation\Rule::in(array_column(C::TAGS, 'id'))],
    ], ['file.required' => $x('chooseFile'), 'file.file' => $x('chooseFile'), 'target.required' => $x('chooseMachine'), 'target.in' => $x('chooseMachine')]);

    return back()->with('sucesso', ['title' => $x('contactsImported'), 'detail' => $request->file('file')->getClientOriginalName().' → '.$x($data['target'])]);
});

Route::post("$base/email/contacts/move", function (Request $request) use ($x) {
    $machines = array_column(C::MACHINES, 'id');
    $data = $request->validateWithBag('move', [
        'source' => ['required', Illuminate\Validation\Rule::in($machines)],
        'dest' => ['required', Illuminate\Validation\Rule::in($machines), 'different:source'],
    ], [
        'source.required' => $x('chooseMachine'), 'source.in' => $x('chooseMachine'),
        'dest.required' => $x('chooseMachine'), 'dest.in' => $x('chooseMachine'), 'dest.different' => $x('differentMachines'),
    ]);

    return back()->with('sucesso', ['title' => $x('contactsMoved'), 'detail' => $x($data['source']).' → '.$x($data['dest'])]);
});

// ---------- import: the steps go to the queue; the page follows the progress (DemoClms::importSteps) ----------

Route::post("$base/import/queue", function (Request $request) {
    $steps = C::importSteps();
    if (! C::importBusy($steps)) {
        $step = (string) $request->input('step');
        $ids = $step === 'all'
            ? array_column(array_filter($steps, fn ($s) => $s['state'] !== 'done'), 'id')
            : array_column(array_filter($steps, fn ($s) => $s['id'] === $step && $s['state'] !== 'done'), 'id');
        C::importQueue($ids);
    }

    return back();
});

Route::post("$base/import/reset", function () {
    if (! C::importBusy(C::importSteps())) {
        C::importSave(C::importInitial());
    }

    return back();
});

// ---------- videos ----------

// sync the catalog / check the files (a real app would call the Vimeo API or read the disk)
Route::post("$base/videos/vimeo/sync", function (Request $request) use ($x) {
    $title = $request->input('kind') === 'check' ? $x('filesChecked') : $x('catalogSynced');

    return back()->with('sucesso', ['title' => $title, 'detail' => $x('videosCount', ['n' => count(C::vimeoVideos())])]);
});

// download: the pending ones, the failed ones (retry) or one video (?id=)
Route::post("$base/videos/vimeo/start", function (Request $request) {
    $state = $request->input('state') === 'vError' ? 'vError' : 'vPending';
    C::vimeoStart([$state], $request->filled('id') ? (int) $request->input('id') : null);

    return back();
});

Route::post("$base/videos/s3/map", function (Request $request) {
    $file = (string) $request->input('file');
    $lesson = (string) $request->input('lesson');
    $map = C::s3Map();
    if (array_key_exists($file, $map)) {
        $map[$file] = in_array($lesson, array_column(C::lessons(), 'id'), true) ? $lesson : null;
        session(['demo.clms.s3Map' => $map]);
    }

    return back();
});

Route::post("$base/videos/s3/send", function () {
    if (array_filter(C::s3Map()) && ! C::s3Sending()) {
        session(['demo.clms.s3At' => microtime(true)]);
    }

    return back();
});
