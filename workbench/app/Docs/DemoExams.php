<?php

namespace Workbench\App\Docs;

use Celke\Kole\Format;
use Celke\Kole\Language;

/**
 * The Concursos solution (kole-react's demo/pages/solutions/exams: data.ts), the logged-in area of
 * the candidate. Fixed data, the same screens every time; what the person changes (plan simulated,
 * exams, favorites, answer sheet, cards studied, points, the role's structure) lives in the
 * session, as a real app would keep it in the database.
 */
class DemoExams
{
    public const BASE = '/solutions/exams';

    public const TENDER = 'Prefeitura de Itaquara 2026';

    public const CANDIDATE = ['name' => 'Marina Duarte', 'first' => 'Marina', 'email' => 'marina.duarte@exemplo.com', 'alias' => 'marinad', 'reviews' => 1284];

    /** "Today" of the sample (charts, dates): fixed, so the screenshots don't change. */
    public const TODAY = '2026-12-09';

    /** Exams the candidate registered (position_users): role key + exam (proper name). */
    public const MY_EXAMS = [
        ['id' => 'p2', 'role' => 'roleAnalyst', 'exam' => 'Prefeitura de Itaquara 2026'],
        ['id' => 'p3', 'role' => 'roleAccounting', 'exam' => 'Saneamento 2026'],
        ['id' => 'p1', 'role' => 'roleAuditor', 'exam' => 'TCE 2026'],
    ];

    /** "Últimos concursos" of the dashboard: every role with a ranking open in the system. */
    public const LATEST_EXAMS = [
        ['id' => 'l1', 'role' => 'roleAnalyst', 'exam' => 'Prefeitura de Itaquara 2026'],
        ['id' => 'l2', 'role' => 'roleTeacher', 'exam' => 'Prefeitura de Itaquara 2026'],
        ['id' => 'l3', 'role' => 'roleAccounting', 'exam' => 'Saneamento 2026'],
        ['id' => 'l4', 'role' => 'roleAuditor', 'exam' => 'TCE 2026'],
        ['id' => 'l5', 'role' => 'roleNurse', 'exam' => 'Universidade Estadual 2026'],
        ['id' => 'l6', 'role' => 'roleAgent', 'exam' => 'Concurso Unificado 2026'],
        ['id' => 'l7', 'role' => 'roleTechnician', 'exam' => 'Agência Reguladora 2027'],
        ['id' => 'l8', 'role' => 'roleAssistant', 'exam' => 'Câmara de Vale Verde 2026'],
    ];

    /** Role categories the search of "Cadastrar concurso" finds (position_categories). */
    public const ROLE_CATEGORIES = ['roleAnalyst', 'roleAccounting', 'roleAuditor', 'roleTeacher', 'roleNurse', 'roleAgent', 'roleTechnician', 'roleAssistant'];

    /** Subjects (exam_modules): acronym, name key, questions, points per question, penalty, cut and group. */
    public const MODULES = [
        ['id' => 'm1', 'acronym' => 'LP', 'name' => 'modPortuguese', 'questions' => 10, 'points' => 1, 'penalty' => null, 'cut' => 5, 'group' => 'g1'],
        ['id' => 'm2', 'acronym' => 'RL', 'name' => 'modLogic', 'questions' => 10, 'points' => 1, 'penalty' => null, 'cut' => null, 'group' => 'g1'],
        ['id' => 'm3', 'acronym' => 'INF', 'name' => 'modComputing', 'questions' => 10, 'points' => 1, 'penalty' => null, 'cut' => null, 'group' => 'g1'],
        ['id' => 'm4', 'acronym' => 'CE', 'name' => 'modSpecific', 'questions' => 20, 'points' => 2, 'penalty' => 0.5, 'cut' => 24, 'group' => 'g2'],
    ];

    public const GROUPS = [
        ['id' => 'g1', 'name' => 'groupBasic', 'cut' => 15],
        ['id' => 'g2', 'name' => 'groupSpecific', 'cut' => 24],
    ];

    /** Stages → exams → booklets of the role (position_stages, exams, exam_booklet_types). */
    public const STAGES = [
        ['id' => 's1', 'order' => 1, 'name' => 'stageObjective', 'active' => true, 'exams' => [
            ['id' => 'e1', 'name' => 'examMorning', 'active' => true, 'booklets' => [
                ['id' => 'b1', 'order' => 1, 'name' => 'bookletWhite', 'active' => true],
                ['id' => 'b2', 'order' => 2, 'name' => 'bookletYellow', 'active' => true],
                ['id' => 'b3', 'order' => 3, 'name' => 'bookletBlue', 'active' => false],
            ]],
        ]],
        ['id' => 's2', 'order' => 2, 'name' => 'stageTitles', 'active' => false, 'exams' => []],
    ];

    /** Competition types of the stage (tabs of the ranking). */
    public const COMPETITIONS = [
        ['id' => 'ac', 'acronym' => 'AC', 'name' => 'compBroad'],
        ['id' => 'pcd', 'acronym' => 'PcD', 'name' => 'compDisabled'],
        ['id' => 'pn', 'acronym' => 'PN', 'name' => 'compBlack'],
    ];

    private const NAMES = [
        'Ana Ribeiro', 'Bruno Carvalho', 'Carla Mendes', 'Diego Martins', 'Elisa Rocha', 'Fábio Nunes', 'Gabriela Lima', 'Henrique Dias',
        'Isabela Costa', 'João Pereira', 'Karina Alves', 'Lucas Farias', 'Natália Gomes', 'Otávio Barros', 'Paula Teixeira', 'Rafael Moura',
        'Sabrina Lopes', 'Tiago Freitas', 'Vanessa Prado', 'William Souza',
    ];

    public const PARTICIPANTS = ['ac' => 1326, 'pcd' => 64, 'pn' => 212];

    public const ENROLLED = 12480;

    /** The candidate's place in the broad competition (the only tab she's in). */
    public const OWN_POSITION = 12;

    public const RANKING_SIZE = 20;

    /** Free: delayed ranking, open only within ±5 places of the candidate. */
    public const FREE_WINDOW = 5;

    /** Basic: detailed views per month. */
    public const BASIC_CAP = 7;

    public const BASIC_USED = 3;

    /** Scores of the candidate failed by the minimum score: 53 in total, 23 of 24 in CE. */
    private const REPROVED = [
        ['points' => 10, 'hits' => 10, 'errors' => 0, 'blank' => 0, 'percent' => 100],
        ['points' => 10, 'hits' => 10, 'errors' => 0, 'blank' => 0, 'percent' => 100],
        ['points' => 10, 'hits' => 10, 'errors' => 0, 'blank' => 0, 'percent' => 100],
        ['points' => 23, 'hits' => 13, 'errors' => 6, 'blank' => 1, 'percent' => 57.5],
    ];

    // ---------- flashcards ----------

    public const MY_DECKS = [
        ['id' => 'd1', 'title' => 'deckActs', 'cards' => 48, 'children' => 3],
        ['id' => 'd2', 'title' => 'deckCrase', 'cards' => 36, 'ai' => true],
        ['id' => 'd3', 'title' => 'deckLogic', 'cards' => 22],
    ];

    public const PUBLIC_DECKS = [
        ['id' => 'pd1', 'title' => 'deckLaw8112', 'cards' => 120, 'children' => 3, 'path' => 'pathLegislation'],
        ['id' => 'pd2', 'title' => 'deckConstitution', 'cards' => 95, 'children' => 2, 'path' => 'pathLegislation', 'preview' => true],
        ['id' => 'pd3', 'title' => 'deckProcurement', 'cards' => 80, 'path' => 'pathLegislation', 'ai' => true],
        ['id' => 'pd4', 'title' => 'deckExcel', 'cards' => 40, 'path' => 'pathComputing'],
        ['id' => 'pd5', 'title' => 'deckBudget', 'cards' => 64, 'path' => 'pathFinance', 'preview' => true],
        ['id' => 'pd6', 'title' => 'deckEthics', 'cards' => 30, 'path' => 'pathLegislation', 'ai' => true],
        ['id' => 'pd7', 'title' => 'deckSecurity', 'cards' => 52, 'path' => 'pathComputing'],
    ];

    public const SUBDECKS = [
        ['id' => 'sd1', 'title' => 'subConcept', 'cards' => 20, 'due' => 5],
        ['id' => 'sd2', 'title' => 'subRevocation', 'cards' => 16, 'due' => 4],
        ['id' => 'sd3', 'title' => 'subCaseLaw', 'cards' => 12, 'due' => 0, 'locked' => 'Standard'],
    ];

    /** Cards of the studied deck: front, back and (some) hint keys. */
    public const CARDS = [
        ['id' => 'c1', 'front' => 'card1Front', 'back' => 'card1Back', 'hint' => 'card1Hint'],
        ['id' => 'c2', 'front' => 'card2Front', 'back' => 'card2Back'],
        ['id' => 'c3', 'front' => 'card3Front', 'back' => 'card3Back', 'hint' => 'card3Hint'],
        ['id' => 'c4', 'front' => 'card4Front', 'back' => 'card4Back'],
    ];

    /** Buttons of the answer: rating and when the card comes back. */
    public const RATINGS = [
        ['id' => 'again', 'label' => 'again', 'next' => 'nextAgain', 'severity' => 'danger'],
        ['id' => 'hard', 'label' => 'hard', 'next' => 'nextHard', 'severity' => 'warning'],
        ['id' => 'good', 'label' => 'good', 'next' => 'nextGood', 'severity' => 'success'],
        ['id' => 'easy', 'label' => 'easy', 'next' => 'nextEasy', 'severity' => 'info'],
    ];

    /** Cards due today in the studied deck. */
    public const DECK_DUE = 12;

    public const DAILY_REVIEWS = [12, 18, 0, 25, 30, 22, 14, 0, 0, 28, 35, 31, 20, 16, 24, 0, 19, 27, 33, 38, 29, 21, 0, 17, 26, 32, 40, 36, 30, 22];

    public const DAILY_MINUTES = [3, 4, 0, 6, 7, 5, 3, 0, 0, 6, 8, 7, 5, 4, 5, 0, 4, 6, 7, 9, 7, 5, 0, 4, 6, 7, 9, 8, 7, 18];

    public const WEEKLY_RETENTION = [72, 75, null, 78, 81, 80, 84, 86];

    public const FORECAST = [12, 9, 14, 6, 11, 8, 3, 10, 7, 5, 9, 4, 6, 2];

    public const SLOWEST = [
        ['front' => 'card3Front', 'seconds' => 41, 'answers' => 6],
        ['front' => 'card1Front', 'seconds' => 33, 'answers' => 9],
        ['front' => 'card4Front', 'seconds' => 27, 'answers' => 4],
    ];

    // ---------- account ----------

    public const POINTS = 1240;

    public const ACTIVE_GRANT = ['role' => 'Basic', 'until' => '2027-01-15', 'source' => 'points'];

    public const QUEUED_GRANTS = [['role' => 'Standard', 'days' => 30, 'source' => 'coupon']];

    public const PRICES = [
        ['id' => 'pr1', 'role' => 'Basic', 'days' => 30, 'cost' => 600],
        ['id' => 'pr2', 'role' => 'Standard', 'days' => 30, 'cost' => 900, 'promo' => true],
        ['id' => 'pr3', 'role' => 'Premium', 'days' => 30, 'cost' => 1500],
        ['id' => 'pr4', 'role' => 'Standard', 'days' => 180, 'cost' => 4800],
    ];

    public const REFERRAL_SEV = ['credited' => 'success', 'rejected' => 'danger', 'awaiting' => 'warning', 'review' => 'info'];

    public const REFERRALS = [
        ['name' => 'Lucas Farias', 'date' => '2026-11-28', 'status' => 'credited'],
        ['name' => 'Paula Teixeira', 'date' => '2026-12-02', 'status' => 'awaiting'],
        ['name' => 'Otávio Barros', 'date' => '2026-12-05', 'status' => 'review'],
        ['name' => 'Sabrina Lopes', 'date' => '2026-10-19', 'status' => 'rejected'],
    ];

    public const REDEMPTIONS = [
        ['date' => '2026-12-01T09:42', 'role' => 'Basic', 'days' => 30, 'points' => 600],
        ['date' => '2026-10-31T18:15', 'role' => 'Basic', 'days' => 30, 'points' => 600],
    ];

    public const REFERRAL_LINK = 'https://exemplo.com.br/r/marinad';

    /** Filled answer sheet: the first 32 questions, the rest blank (still to type). */
    private const SHEET = 'BDACEBADCBEACDBADCEBACDEBDACBEAD';

    // ---------- texts and formats ----------

    /** A text of the exams dictionary: x('dashboard'), x('hello', ['name' => 'Marina']). */
    public static function x(string $key, array $values = []): string
    {
        return t('pages.examsApp.texts.'.$key, $values);
    }

    /** Plural text ({ one, other }): xp('cards', 48) → "48 cards". */
    public static function xp(string $key, int|float $n, array $values = []): string
    {
        return t('pages.examsApp.texts.'.$key.'.'.($n == 1 ? 'one' : 'other'), ['n' => $n] + $values);
    }

    /** A name that is a dictionary key (roleAnalyst, modLogic…) or typed by the person. */
    public static function label(string $name, string $prefix): string
    {
        return str_starts_with($name, $prefix) && Text::has('pages.examsApp.texts.'.$name) ? self::x($name) : $name;
    }

    public static function url(string $path = ''): string
    {
        return self::BASE.$path;
    }

    public static function number(float|int $n, int $digits = 0): string
    {
        return Format::number($n, $digits, $digits);
    }

    /** dd/mm/yyyy (mm/dd/yyyy in English), as Intl.DateTimeFormat in kole-react. */
    public static function date(string $iso): string
    {
        [$y, $m, $d] = explode('-', substr($iso, 0, 10));

        return Language::current() === 'en' ? "$m/$d/$y" : "$d/$m/$y";
    }

    /** dd/mm/yyyy hh:mm (en: mm/dd/yyyy, hh:mm AM). */
    public static function dateTime(string $iso): string
    {
        $time = substr($iso, 11, 5);
        if (Language::current() === 'en') {
            [$h, $min] = array_map('intval', explode(':', $time));
            $time = sprintf('%02d:%02d %s', $h % 12 ?: 12, $min, $h < 12 ? 'AM' : 'PM');
        }

        return self::date($iso).', '.$time;
    }

    /** dd/mm (mm/dd in English). */
    public static function short(string $iso): string
    {
        [, $m, $d] = explode('-', $iso);

        return Language::current() === 'en' ? "$m/$d" : "$d/$m";
    }

    /** `aaaa-mm-dd` of `days` days from TODAY (negative = before). */
    public static function dayFrom(int $days): string
    {
        return (new \DateTimeImmutable(self::TODAY))->modify(($days >= 0 ? '+' : '').$days.' days')->format('Y-m-d');
    }

    // ---------- state (session) ----------

    private static function initial(): array
    {
        $answers = [];
        foreach (str_split(self::SHEET) as $i => $c) {
            $answers[$i + 1] = $c;
        }

        return [
            'plan' => 'basic',
            'myExams' => self::MY_EXAMS,
            'favorites' => ['pd1'],
            'stages' => self::STAGES,
            'modules' => self::MODULES,
            'groups' => self::GROUPS,
            'mode' => 'block',
            'answers' => $answers,
            'studied' => 0,
            'points' => self::POINTS,
            'extraRoles' => [],
            'seq' => 0,
        ];
    }

    public static function state(?string $key = null): mixed
    {
        $s = session('demo.exams', []) + self::initial();

        return $key ? $s[$key] : $s;
    }

    public static function set(array $changes): void
    {
        session(['demo.exams' => array_merge(self::state(), $changes)]);
    }

    public static function nextId(string $prefix): string
    {
        $n = self::state('seq') + 1;
        self::set(['seq' => $n]);

        return $prefix.$n;
    }

    public static function matches(string $text, string $term): bool
    {
        return $term === '' || str_contains(mb_strtolower($text), mb_strtolower(trim($term)));
    }

    // ---------- exam structure and ranking ----------

    public static function maxScore(): float
    {
        return array_sum(array_map(fn ($m) => $m['questions'] * $m['points'], self::MODULES));
    }

    public static function questionsTotal(array $modules): int
    {
        return array_sum(array_column($modules, 'questions'));
    }

    /** Scores fall with the position; small variations keep the subjects different. */
    private static function scoreOf(int $position, int $salt): array
    {
        $out = [];
        foreach (self::MODULES as $mi => $m) {
            $skill = 0.95 - $position * 0.0005 - (($position * ($mi + 3) + $salt * 2 + $mi) % 6) * 0.045;
            $hits = max(0, min($m['questions'], (int) floor($m['questions'] * $skill + 0.5)));
            $blank = ($position + $mi + $salt) % 4 === 0 && $hits < $m['questions'] ? 1 : 0;
            $errors = $m['questions'] - $hits - $blank;
            $points = max(0, $hits * $m['points'] - $errors * ($m['penalty'] ?? 0));
            $out[] = ['points' => $points, 'hits' => $hits, 'errors' => $errors, 'blank' => $blank, 'percent' => $points / ($m['questions'] * $m['points']) * 100];
        }

        return $out;
    }

    /** One page of the ranking of a competition type: sorted by total, with fixed names. */
    public static function rankingPage(string $competition, int $page): array
    {
        $salt = ['ac' => 0, 'pcd' => 3, 'pn' => 1][$competition];
        $total = self::PARTICIPANTS[$competition];
        $offset = ($page - 1) * self::RANKING_SIZE;
        $rows = [];
        for ($i = 0; $i < max(0, min(self::RANKING_SIZE, $total - $offset)); $i++) {
            $modules = self::scoreOf($offset + $i + 1, $salt);
            $rows[] = ['modules' => $modules, 'total' => array_sum(array_column($modules, 'points'))];
        }
        usort($rows, fn ($a, $b) => $b['total'] <=> $a['total']);

        return array_map(function ($r, $i) use ($competition, $offset, $salt) {
            $position = $offset + $i + 1;
            $own = $competition === 'ac' && $position === self::OWN_POSITION;
            // the last one of the first page: good total, but below the cut of Conhecimentos específicos (24)
            $reproved = $competition === 'ac' && $position === self::RANKING_SIZE ? 'm4' : null;
            $modules = $reproved ? self::REPROVED : $r['modules'];

            return [
                'position' => $position,
                'name' => $own ? self::CANDIDATE['name'] : self::NAMES[($position - 1 + $salt * 7) % count(self::NAMES)],
                'own' => $own,
                'total' => array_sum(array_column($modules, 'points')),
                'modules' => $modules,
                'reproved' => $reproved,
            ];
        }, $rows, array_keys($rows));
    }

    /** The candidate's row (broad competition, first page). */
    public static function ownRow(): array
    {
        return collect(self::rankingPage('ac', 1))->firstWhere('own', true);
    }

    // ---------- flashcards ----------

    /** "48 cards · 3 subflashcards" (and, in public decks, where and how much is open). */
    public static function deckMeta(array $deck): string
    {
        return implode(' · ', array_filter([
            isset($deck['path']) ? self::x('inPath', ['path' => self::x($deck['path'])]) : null,
            isset($deck['path']) ? (! empty($deck['preview']) ? self::x('preview20') : self::x('complete')) : self::xp('cards', $deck['cards']),
            ! empty($deck['children']) ? self::xp('subdecks', $deck['children']) : null,
        ]));
    }

    /** The card being studied (the queue moves on with each answer). */
    public static function card(): array
    {
        return self::CARDS[self::state('studied') % count(self::CARDS)];
    }

    public static function due(): int
    {
        return max(0, self::DECK_DUE - self::state('studied'));
    }
}
