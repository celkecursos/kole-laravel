<?php

namespace Workbench\App\Docs;

use Celke\Kole\Language;

/**
 * The CLMS solution (kole-react's demo/pages/solutions/clms: data.ts and the panels' sample data).
 * Fixed data, the same screens every time; what the person changes (lessons watched, archived
 * courses, questions, terms, certificates, users, the course's order…) lives in the session, as a
 * real app would keep it in the database.
 */
class DemoClms
{
    public const BASE = '/solutions/clms';

    public const STUDENT = ['name' => 'Gabrielly Ribeiro da Silva', 'first' => 'Gabrielly', 'email' => 'gabrielly@exemplo.com'];

    public const INSTRUCTOR = 'Cesar Szpak';

    /** The systems of the switcher (Clms.tsx SYSTEMS). */
    public const SYSTEMS = [
        ['id' => 'admin', 'key' => 'sysAdmin', 'desc' => 'Celke Adm', 'icon' => 'settings', 'color' => 'primary', 'route' => '/admin'],
        ['id' => 'student', 'key' => 'sysStudent', 'desc' => 'Celke CLMS', 'icon' => 'play', 'color' => 'chart-3', 'route' => '/student'],
        ['id' => 'email', 'key' => 'sysEmail', 'desc' => 'Celke LeadEmail', 'icon' => 'mail', 'color' => 'chart-2', 'route' => '/email'],
        ['id' => 'import', 'key' => 'sysImport', 'desc' => 'Celke Import', 'icon' => 'download', 'color' => 'chart-4', 'route' => '/import'],
        ['id' => 'videos', 'key' => 'sysVideos', 'desc' => 'Celke Video', 'icon' => 'image', 'color' => 'chart-5', 'route' => '/videos'],
    ];

    public const ENROLLMENTS = [
        ['id' => 'c1', 'titleKey' => 'c1', 'batch' => 4, 'status' => 'active', 'hours' => 4, 'total' => 14, 'done' => 0, 'badge' => 'free'],
        ['id' => 'c2', 'titleKey' => 'c2', 'batch' => 2, 'status' => 'active', 'hours' => 32, 'total' => 30, 'done' => 9],
        ['id' => 'c3', 'titleKey' => 'c3', 'batch' => 1, 'status' => 'active', 'hours' => 24, 'total' => 18, 'done' => 18, 'certificate' => ['issued' => '2026-10-14']],
        ['id' => 'c7', 'titleKey' => 'c7', 'batch' => 2, 'status' => 'active', 'hours' => 22, 'total' => 20, 'done' => 20, 'certificate' => []],
        ['id' => 'c4', 'titleKey' => 'c4', 'batch' => 3, 'status' => 'active', 'hours' => 18, 'total' => 16, 'done' => 0, 'badge' => 'awaitingPayment'],
        ['id' => 'c5', 'titleKey' => 'c5', 'batch' => 1, 'status' => 'archived', 'hours' => 20, 'total' => 24, 'done' => 6],
        ['id' => 'c8', 'titleKey' => 'c8', 'batch' => 1, 'status' => 'discontinued', 'hours' => 16, 'total' => 12, 'done' => 4],
    ];

    /** Modules and lessons of the detailed course (c1): ids (title keys) and minutes. */
    public const MODULES = [
        ['id' => 'mIntro', 'lessons' => [['l1', 4], ['l2', 6]]],
        ['id' => 'mLogin', 'lessons' => [['l3', 9], ['l4', 12], ['l5', 8], ['l6', 11], ['l7', 16], ['l8', 13]]],
        ['id' => 'mLayout', 'lessons' => [['l9', 10], ['l10', 14], ['l11', 15]]],
        ['id' => 'mDb', 'lessons' => [['l12', 12], ['l13', 17], ['l14', 14]]],
    ];

    /** Links a lesson can have (registered in the admin): text keys, address, icon; `partner` = sponsored. */
    public const LINKS = [
        'hosting' => ['title' => 'linkHosting', 'text' => 'linkHostingText', 'href' => 'https://exemplo.com/hospedagem', 'icon' => 'globe', 'partner' => true],
        'composerDocs' => ['title' => 'linkComposerDocs', 'host' => 'getcomposer.org', 'href' => 'https://getcomposer.org/doc/', 'icon' => 'file-text'],
        'xampp' => ['title' => 'linkXampp', 'host' => 'apachefriends.org', 'href' => 'https://www.apachefriends.org/', 'icon' => 'download'],
        'laravelDocs' => ['title' => 'linkLaravelDocs', 'host' => 'laravel.com', 'href' => 'https://laravel.com/docs', 'icon' => 'file-text'],
    ];

    /**
     * Lessons whose video is on Vimeo (the rest are files on S3): each lesson chooses. In the demo
     * the Vimeo ones use a stand-in of Vimeo's player (media/vimeo-player.html), without internet.
     */
    public const VIMEO_LESSONS = ['l2', 'l5', 'l10'];

    /** Materials of each lesson: source code (not every lesson has it) and its links. */
    public const MATERIALS = [
        'l3' => ['links' => ['xampp', 'hosting']],
        'l4' => ['source' => true, 'links' => ['composerDocs', 'hosting']],
        'l7' => ['source' => true, 'links' => ['laravelDocs']],
        'l8' => ['source' => true],
        'l9' => ['source' => true, 'links' => ['hosting']],
        'l12' => ['source' => true, 'links' => ['laravelDocs']],
    ];

    private const QUESTIONS = [
        ['id' => 'q1', 'title' => 'q1', 'text' => 'q1Text', 'author' => 'Ana Souza', 'hoursAgo' => 52, 'lesson' => 'l4', 'attachment' => 'erro-composer.png', 'answers' => [
            ['id' => 'a1', 'text' => 'q1A1', 'author' => self::INSTRUCTOR, 'hoursAgo' => 30, 'instructor' => true],
            ['id' => 'a2', 'text' => 'q1A2', 'author' => 'Ana Souza', 'hoursAgo' => 28],
        ]],
        ['id' => 'q2', 'title' => 'q2', 'text' => 'q2Text', 'author' => 'Bruno Lima', 'hoursAgo' => 3, 'lesson' => 'l4', 'answers' => []],
        ['id' => 'q3', 'title' => 'q3', 'text' => 'q3Text', 'author' => 'Carla Mendes', 'hoursAgo' => 120, 'lesson' => 'l8', 'answers' => [['id' => 'a3', 'text' => 'q3A1', 'author' => self::INSTRUCTOR, 'hoursAgo' => 110, 'instructor' => true]]],
        ['id' => 'q4', 'title' => 'q4', 'text' => 'q4Text', 'author' => 'Diego Alves', 'hoursAgo' => 200, 'lesson' => 'l6', 'answers' => [['id' => 'a4', 'text' => 'q4A1', 'author' => self::INSTRUCTOR, 'hoursAgo' => 190, 'instructor' => true]]],
    ];

    /** A text of the CLMS dictionary: x('myCourses'), x('batch', ['n' => 2]). */
    public static function x(string $key, array $values = []): string
    {
        return t('pages.clms.texts.'.$key, $values);
    }

    public static function url(string $path = ''): string
    {
        return self::BASE.$path;
    }

    /** The system (panel) of a path: admin · email · import · videos · student. */
    public static function systemOf(string $path): string
    {
        $part = explode('/', trim(substr('/'.ltrim($path, '/'), strlen(self::BASE) + 1), '/'))[0] ?? '';

        return in_array($part, ['admin', 'email', 'import', 'videos'], true) ? $part : 'student';
    }

    // ---------- state (session) ----------

    private static function initial(): array
    {
        return [
            'courseId' => 'c1',
            'current' => 'l4',
            'watched' => ['l1', 'l2', 'l3'],
            'status' => array_column(self::ENROLLMENTS, 'status', 'id'),
            'questions' => self::QUESTIONS,
            'topic' => 'q1',
            'termsAccepted' => false,
            'issued' => [],
            'seq' => 0,
            'removedUsers' => [],
            'adminCourse' => null,
            'machinesOn' => [],
            'seqOrder' => null,
            'seqChanged' => false,
        ];
    }

    public static function state(?string $key = null): mixed
    {
        $s = session('demo.clms', []) + self::initial();

        return $key ? $s[$key] : $s;
    }

    public static function set(array $changes): void
    {
        session(['demo.clms' => array_merge(self::state(), $changes)]);
    }

    public static function nextId(string $prefix): string
    {
        $n = self::state('seq') + 1;
        self::set(['seq' => $n]);

        return $prefix.$n;
    }

    // ---------- student area ----------

    public static function course(array $e): string
    {
        return t('pages.siteCourses.texts.'.$e['titleKey']);
    }

    public static function enrollment(?string $id = null): array
    {
        $id ??= self::state('courseId');

        return collect(self::ENROLLMENTS)->firstWhere('id', $id) ?? self::ENROLLMENTS[0];
    }

    /** dd/mm/yyyy (mm/dd/yyyy in English), as Intl.DateTimeFormat in kole-react. */
    public static function date(string $iso): string
    {
        [$y, $m, $d] = explode('-', $iso);

        return Language::current() === 'en' ? "$m/$d/$y" : "$d/$m/$y";
    }

    public static function lessonIds(): array
    {
        return array_merge(...array_map(fn ($m) => array_column($m['lessons'], 0), self::MODULES));
    }

    public static function minutesOf(string $id): int
    {
        foreach (self::MODULES as $m) {
            foreach ($m['lessons'] as [$l, $min]) {
                if ($l === $id) {
                    return $min;
                }
            }
        }

        return 0;
    }

    /** The modules in <x-kole::lesson-list>'s format, each lesson opening the lesson page. */
    public static function modules(): array
    {
        $watched = self::state('watched');

        return array_map(fn ($m) => [
            'id' => $m['id'],
            'title' => self::x($m['id']),
            'lessons' => array_map(fn ($l, $i) => array_filter([
                'id' => $l[0],
                'title' => self::x($l[0]),
                'duration' => $l[1].' min',
                'watched' => in_array($l[0], $watched, true),
                'href' => url(self::url('/student/lesson/open/'.$l[0])),
                'tag' => $m['id'] === 'mIntro' && $i === 0 ? self::x('free') : null,
            ], fn ($v) => $v !== null), $m['lessons'], array_keys($m['lessons'])),
        ], self::MODULES);
    }

    /** Lessons watched of a course: the detailed one counts the state; the others, the fixed number. */
    public static function doneOf(array $e): int
    {
        return $e['id'] === 'c1' ? count(self::state('watched')) : $e['done'];
    }

    public static function totalOf(array $e): int
    {
        return $e['id'] === 'c1' ? count(self::lessonIds()) : $e['total'];
    }

    /** The course whose certificate waits for the person's details (the open one, or c7). */
    public static function certificateCourse(): array
    {
        $e = self::enrollment();

        return isset($e['certificate']) && empty($e['certificate']['issued']) ? $e : self::enrollment('c7');
    }

    /** Questions of the state →<x-kole::qa-list>'s format (sample texts come from the dictionary). */
    public static function qa(array $list): array
    {
        $now = now();
        $text = fn ($item, $k) => ! empty($item['typed']) ? $item[$k] : self::x($item[$k]);

        return array_map(fn ($q) => [
            'id' => $q['id'],
            'title' => $text($q, 'title'),
            'text' => $text($q, 'text'),
            'author' => ['name' => $q['author']],
            'date' => $now->copy()->subHours($q['hoursAgo']),
            'attachments' => ! empty($q['attachment']) ? [['name' => $q['attachment'], 'href' => '#']] : [],
            'answers' => array_map(fn ($a) => [
                'id' => $a['id'],
                'text' => $text($a, 'text'),
                'author' => ['name' => $a['author']],
                'date' => $now->copy()->subHours($a['hoursAgo']),
                'instructor' => ! empty($a['instructor']),
            ], $q['answers']),
        ], $list);
    }

    public static function ask(string $title, string $text, ?string $lesson, ?string $attachment): string
    {
        $id = self::nextId('n');
        self::set(['questions' => array_merge([[
            'id' => $id, 'title' => $title, 'text' => $text, 'typed' => true, 'author' => self::STUDENT['name'],
            'hoursAgo' => 0, 'lesson' => $lesson, 'attachment' => $attachment, 'answers' => [],
        ]], self::state('questions'))]);

        return $id;
    }

    public static function answer(string $questionId, string $text): void
    {
        $id = self::nextId('r');
        self::set(['questions' => array_map(fn ($q) => $q['id'] === $questionId
            ? [...$q, 'answers' => [...$q['answers'], ['id' => $id, 'text' => $text, 'typed' => true, 'author' => self::STUDENT['name'], 'hoursAgo' => 0]]]
            : $q, self::state('questions'))]);
    }

    // ---------- admin panel (Admin.tsx) ----------

    private const NAMES = [
        'Gabrielly Ribeiro da Silva', 'Cesar Szpak', 'Ana Souza', 'Bruno Lima', 'Carla Mendes', 'Diego Alves', 'Eduarda Costa', 'Felipe Rocha',
        'Giovana Martins', 'Henrique Dias', 'Isabela Freitas', 'João Pereira', 'Larissa Gomes', 'Marcos Vieira', 'Natália Ramos', 'Otávio Nunes',
        'Paula Teixeira', 'Rafael Moreira', 'Sabrina Lopes', 'Tiago Barros', 'Úrsula Pinto', 'Vinícius Cardoso', 'Yasmin Correia', 'Wagner Duarte',
    ];

    private const ROLE_OF = ['student', 'super', 'student', 'student', 'support', 'student', 'teacher', 'student', 'admin', 'student', 'student', 'student'];

    public const ROLES = [
        ['id' => 'super', 'key' => 'roleSuper', 'locked' => true],
        ['id' => 'admin', 'key' => 'roleAdmin'],
        ['id' => 'support', 'key' => 'roleSupport'],
        ['id' => 'teacher', 'key' => 'roleTeacher'],
        ['id' => 'student', 'key' => 'roleStudent'],
    ];

    public const GROUPS = [
        ['id' => 'users', 'key' => 'gUsers', 'perms' => [['users.view', 'pView'], ['users.create', 'pCreate'], ['users.edit', 'pEdit'], ['users.delete', 'pDelete'], ['users.export', 'pExport']]],
        ['id' => 'courses', 'key' => 'gCourses', 'perms' => [['courses.view', 'pView'], ['courses.edit', 'pEdit'], ['forum.answer', 'pAnswer']]],
        ['id' => 'certificates', 'key' => 'gCertificates', 'perms' => [['certificates.view', 'pView'], ['certificates.issue', 'pIssue']]],
        ['id' => 'club', 'key' => 'gClub', 'perms' => [['club.view', 'pView'], ['club.points', 'pPoints']]],
        ['id' => 'articles', 'key' => 'gArticles', 'perms' => [['articles.edit', 'pEdit'], ['articles.publish', 'pPublish']]],
    ];

    public const PERMISSIONS = [
        'admin' => ['users.view', 'users.create', 'users.edit', 'users.export', 'courses.view', 'courses.edit', 'forum.answer', 'certificates.view', 'certificates.issue', 'club.view', 'club.points', 'articles.edit', 'articles.publish'],
        'support' => ['users.view', 'users.edit', 'courses.view', 'forum.answer', 'certificates.view', 'certificates.issue', 'club.view'],
        'teacher' => ['courses.view', 'courses.edit', 'forum.answer', 'articles.edit'],
        'student' => [],
    ];

    public const STATUS_SEV = ['on' => 'success', 'off' => 'neutral', 'pending' => 'warning'];

    /** "Ana Souza" → "ana.souza@exemplo.com" (without accents). */
    private static function plain(string $s): string
    {
        return mb_strtolower(\Illuminate\Support\Str::ascii($s));
    }

    public static function users(): array
    {
        return array_map(function ($name, $i) {
            $parts = explode(' ', self::plain($name));

            return [
                'id' => 1041 - $i,
                'name' => $name,
                'email' => $parts[0].'.'.end($parts).'@exemplo.com',
                'role' => self::ROLE_OF[$i % count(self::ROLE_OF)],
                'status' => $i % 9 === 4 ? 'off' : ($i % 7 === 3 ? 'pending' : 'on'),
                'created' => sprintf('2026-%02d-%02d', 11 - intdiv($i, 4), 28 - (($i * 5) % 26)),
            ];
        }, self::NAMES, array_keys(self::NAMES));
    }

    public static function matches(string $text, string $term): bool
    {
        return str_contains(self::plain($text), self::plain($term));
    }

    public static function roleName(string $role): string
    {
        return self::x(collect(self::ROLES)->firstWhere('id', $role)['key']);
    }

    public static function statusName(string $status): string
    {
        return self::x($status);
    }

    public static function permissions(): array
    {
        return session('demo.clms.permissions', self::PERMISSIONS);
    }

    /** The course being edited: modules with their lessons (title, minutes, video). */
    public static function adminModules(): array
    {
        return session('demo.clms.modules') ?? array_map(fn ($m) => [
            'id' => $m['id'],
            'title' => self::x($m['id']),
            'lessons' => array_map(fn ($l, $i) => ['id' => $l[0], 'title' => self::x($l[0]), 'minutes' => $l[1], 'video' => ! ($m['id'] === 'mDb' && $i === 2)], $m['lessons'], array_keys($m['lessons'])),
        ], self::MODULES);
    }

    public static function saveModules(array $modules): void
    {
        session(['demo.clms.modules' => array_values($modules)]);
    }

    // ---------- email (Email.tsx) ----------

    /** Email machines: id (name key), emails in the sequence, contacts, on/off. */
    public const MACHINES = [
        ['id' => 'mach1', 'emails' => 5, 'contacts' => 1842, 'on' => true],
        ['id' => 'mach2', 'emails' => 7, 'contacts' => 963, 'on' => true],
        ['id' => 'mach3', 'emails' => 3, 'contacts' => 214, 'on' => false],
        ['id' => 'mach4', 'emails' => 4, 'contacts' => 3120, 'on' => true],
    ];

    /** The emails of the first machine's sequence: the send day and the counts. */
    public const SEQUENCE = [
        ['id' => 'seq1', 'day' => 0, 'sent' => 1842, 'opens' => 1203, 'clicks' => 512],
        ['id' => 'seq2', 'day' => 1, 'sent' => 1790, 'opens' => 988, 'clicks' => 377],
        ['id' => 'seq3', 'day' => 3, 'sent' => 1655, 'opens' => 801, 'clicks' => 190],
        ['id' => 'seq4', 'day' => 7, 'sent' => 1402, 'opens' => 590, 'clicks' => 141],
        ['id' => 'seq5', 'day' => 14, 'sent' => 1104, 'opens' => 497, 'clicks' => 166],
    ];

    public const TAGS = [
        ['id' => 'tag1', 'contacts' => 412, 'created' => '2025-03-04'],
        ['id' => 'tag2', 'contacts' => 2210, 'created' => '2025-05-19'],
        ['id' => 'tag3', 'contacts' => 1284, 'created' => '2025-01-10'],
        ['id' => 'tag4', 'contacts' => 214, 'created' => '2026-02-22'],
        ['id' => 'tag5', 'contacts' => 538, 'created' => '2026-06-30'],
    ];

    /** Automated actions: the trigger and the action are the keys `{id}T` and `{id}A`. */
    public const ACTIONS = [
        ['id' => 'act1', 'on' => true, 'recursive' => false],
        ['id' => 'act2', 'on' => true, 'recursive' => true],
        ['id' => 'act3', 'on' => false, 'recursive' => false],
    ];

    public const SERVERS = [
        ['id' => 'mkt', 'type' => 'marketing', 'provider' => 'Amazon SES', 'sender' => 'contato@exemplo.com', 'limit' => 50000, 'today' => 18420],
        ['id' => 'trx', 'type' => 'transactional', 'provider' => 'SMTP', 'sender' => 'nao-responda@exemplo.com', 'limit' => 2000, 'today' => 312],
    ];

    /** Percentage with one decimal place at most (0 when there is nothing). */
    public static function pct(int $a, int $b): float
    {
        return $b ? round($a / $b * 1000) / 10 : 0;
    }

    /** Machines with the on/off saved in the session. */
    public static function machines(): array
    {
        $on = self::state('machinesOn');

        return array_map(fn ($m) => ['on' => $on[$m['id']] ?? $m['on']] + $m, self::MACHINES);
    }

    /** The sequence in the saved order or, while not saved, the order being changed. */
    public static function sequence(): array
    {
        $by = array_column(self::SEQUENCE, null, 'id');

        return array_map(fn ($id) => $by[$id], self::state('seqOrder') ?? array_keys($by));
    }

    // ---------- import (Import.tsx) ----------

    /** The 12 steps of the V3 → V8 import, in the order they must run: text key and records. */
    public const IMPORT_STEPS = [
        ['iCourses', 42], ['iBatches', 118], ['iModules', 486], ['iLessons', 3920], ['iUsers', 18240], ['iAccessLog', 96400],
        ['iAccessCount', 18240], ['iEnrollments', 26310], ['iHotmart', 9875], ['iCertificates', 7412], ['iContents', 1260], ['iCpf', 7412],
    ];

    public const IMPORT_SEV = ['done' => 'success', 'running' => 'info', 'queued' => 'neutral', 'error' => 'danger', 'idle' => 'neutral'];

    public const IMPORT_LABEL = ['done' => 'stDone', 'running' => 'stRunning', 'queued' => 'stQueued', 'error' => 'stError', 'idle' => 'stIdle'];

    /** Time of one worker tick (seconds), as the React demo's 350 ms timer. */
    private const TICK = 0.35;

    public static function importInitial(): array
    {
        return array_map(fn ($s, $i) => ['id' => $s[0], 'total' => $s[1], 'done' => $i < 4 ? $s[1] : 0, 'state' => $i < 4 ? 'done' : 'idle'], self::IMPORT_STEPS, array_keys(self::IMPORT_STEPS));
    }

    public static function importBusy(array $steps): bool
    {
        return (bool) array_filter($steps, fn ($s) => in_array($s['state'], ['running', 'queued'], true));
    }

    /**
     * The steps as they are now. A real app has a queue worker; here the ticks that "passed" since
     * the last reading are applied on read (the running step advances; when it ends the next queued
     * one starts; Hotmart fails once halfway, to show the retry).
     */
    public static function importSteps(): array
    {
        $saved = session('demo.clms.import') ?? ['steps' => self::importInitial(), 'at' => microtime(true)];
        $steps = $saved['steps'];
        $ticks = self::importBusy($steps) ? (int) floor((microtime(true) - $saved['at']) / self::TICK) : 0;
        for ($n = 0; $n < $ticks && self::importBusy($steps); $n++) {
            $steps = self::importTick($steps);
        }
        self::importSave($steps, $saved['at'] + $ticks * self::TICK);

        return $steps;
    }

    public static function importSave(array $steps, ?float $at = null): void
    {
        session(['demo.clms.import' => ['steps' => $steps, 'at' => $at ?? microtime(true)]]);
    }

    private static function importTick(array $steps): array
    {
        $i = array_search('running', array_column($steps, 'state'), true);
        if ($i === false) {
            $i = array_search('queued', array_column($steps, 'state'), true);
            if ($i === false) {
                return $steps;
            }
            $steps[$i]['state'] = 'running';
        }
        $s = &$steps[$i];
        $s['done'] = min($s['total'], $s['done'] + (int) ceil($s['total'] / 6));
        if ($s['id'] === 'iHotmart' && empty($s['failedOnce']) && $s['done'] > $s['total'] / 2) {
            $s['failedOnce'] = true;
            $s['state'] = 'error';
            foreach ($steps as &$y) {
                if ($y['state'] === 'queued') {
                    $y['state'] = 'idle';
                }
            }
        } elseif ($s['done'] >= $s['total']) {
            $s['state'] = 'done';
        }

        return $steps;
    }

    /** Puts steps in the queue (a failed one keeps its records and continues). */
    public static function importQueue(array $ids): void
    {
        $steps = array_map(fn ($s) => in_array($s['id'], $ids, true) ? ['state' => 'queued', 'done' => $s['state'] === 'error' ? $s['done'] : 0] + $s : $s, self::importSteps());
        self::importSave($steps);
    }

    // ---------- videos (Videos.tsx) ----------

    public const DL_SEV = ['vDownloaded' => 'success', 'vPending' => 'neutral', 'vDownloading' => 'info', 'vError' => 'danger'];

    /** The course's lessons in a row: id, module, minutes. */
    public static function lessons(): array
    {
        $list = [];
        foreach (self::MODULES as $m) {
            foreach ($m['lessons'] as [$id, $min]) {
                $list[] = ['id' => $id, 'module' => $m['id'], 'minutes' => $min];
            }
        }

        return $list;
    }

    /** Video size (MB) by length. */
    public static function mb(int $minutes): int
    {
        return (int) round($minutes * 11.3);
    }

    /** The batches of the video pages (the first 4 enrollments): value → "course · batch n". */
    public static function batchOptions(): array
    {
        return array_map(fn ($e) => ['value' => $e['id'], 'label' => self::course($e).' · '.self::x('batch', ['n' => $e['batch']])], array_slice(self::ENROLLMENTS, 0, 4));
    }

    /** The batch in the address (?batch=), if it is one of the list; otherwise `$default`. */
    public static function batch(string $default): string
    {
        $b = (string) request('batch');

        return in_array($b, array_column(array_slice(self::ENROLLMENTS, 0, 4), 'id'), true) ? $b : $default;
    }

    /** Analysis: each lesson with video, without video or still only on Vimeo (changes by batch). */
    public static function videoState(int $i): string
    {
        return $i % 7 === 5 ? 'withoutVideo' : ($i % 5 === 3 ? 'onVimeo' : 'withVideo');
    }

    private static function vimeoInitial(): array
    {
        return array_map(fn ($l, $i) => [
            'id' => 845120300 + $i * 137, 'lesson' => $l['id'], 'minutes' => $l['minutes'],
            'state' => $i % 6 === 4 ? 'vError' : ($i < 7 ? 'vDownloaded' : 'vPending'),
            'progress' => $i < 7 && $i % 6 !== 4 ? 100 : 0,
        ], self::lessons(), array_keys(self::lessons()));
    }

    /** Vimeo catalog; one video downloads at a time, +34% a tick (0.3 s), applied on read as in importSteps(). */
    public static function vimeoVideos(): array
    {
        $saved = session('demo.clms.vimeo') ?? ['videos' => self::vimeoInitial(), 'at' => microtime(true)];
        $videos = $saved['videos'];
        $busy = fn () => in_array('vDownloading', array_column($videos, 'state'), true);
        $ticks = $busy() ? (int) floor((microtime(true) - $saved['at']) / 0.3) : 0;
        for ($n = 0; $n < $ticks && $busy(); $n++) {
            $i = array_search('vDownloading', array_column($videos, 'state'), true);
            $videos[$i]['progress'] = min(100, $videos[$i]['progress'] + 34);
            if ($videos[$i]['progress'] >= 100) {
                $videos[$i]['state'] = 'vDownloaded';
            }
        }
        session(['demo.clms.vimeo' => ['videos' => $videos, 'at' => $saved['at'] + $ticks * 0.3]]);

        return $videos;
    }

    /** Puts in the download the videos in one of `$states` (only `$id`, if given). */
    public static function vimeoStart(array $states, ?int $id = null): void
    {
        $videos = self::vimeoVideos();
        if (in_array('vDownloading', array_column($videos, 'state'), true)) {
            return;
        }
        $videos = array_map(fn ($v) => in_array($v['state'], $states, true) && ($id === null || $v['id'] === $id) ? ['state' => 'vDownloading', 'progress' => 0] + $v : $v, $videos);
        session(['demo.clms.vimeo' => ['videos' => $videos, 'at' => microtime(true)]]);
    }

    /** S3: the local files (named by the Vimeo id) and the lesson each one seems to be. */
    public static function s3Files(): array
    {
        return array_map(fn ($l, $i) => ['file' => (845120300 + $i * 137).'.mp4', 'guess' => $i === 5 ? null : $l['id'], 'minutes' => $l['minutes']], array_slice(self::lessons(), 0, 8), range(0, 7));
    }

    /** file → lesson (null: none), as the admin left it. */
    public static function s3Map(): array
    {
        return session('demo.clms.s3Map') ?? array_column(self::s3Files(), 'guess', 'file');
    }

    /** Upload progress (0: not sending): starts at 1, +20 every 0.25 s; at 100 it ends. */
    public static function s3Sending(): int
    {
        $at = session('demo.clms.s3At');
        if (! $at) {
            return 0;
        }
        $value = 1 + 20 * (int) floor((microtime(true) - $at) / 0.25);
        if ($value >= 100) {
            session()->forget('demo.clms.s3At');

            return 0;
        }

        return $value;
    }
}
