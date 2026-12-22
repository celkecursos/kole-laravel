<?php

namespace Workbench\App\Docs;

/** Sample posts of the template website (kole-react demo/pages/site/Site.tsx POSTS). */
class DemoSite
{
    public static function posts(): array
    {
        $s = fn (string $k) => t('pages.site.texts.'.$k);

        return array_map(fn ($p) => ['cat' => $p[0], 'title' => $p[1], 'date' => $p[2]], [
            [$s('guides'), $s('howTakeFirstStep'), '05/11/2026'], [$s('news'), $s('whatChangedNewVersion'), '03/11/2026'],
            [$s('tips'), $s('n7SimpleTipsMake'), '30/10/2026'], [$s('caseStudies'), $s('howCustomerCutCosts'), '27/10/2026'],
            [$s('guides'), $s('fullChecklistBeforeHiring'), '22/10/2026'], [$s('tips'), $s('commonMistakesHowAvoid'), '18/10/2026'],
            [$s('news'), $s('newSupportChannelsYou'), '14/10/2026'], [$s('caseStudies'), $s('spreadsheetsResultsCustomersTurnaround'), '09/10/2026'],
            [$s('guides'), $s('howChooseRightPlan'), '03/10/2026'], [$s('tips'), $s('planYourWeekFifteen'), '29/09/2026'],
            [$s('news'), $s('eventsCalendarNextQuarter'), '24/09/2026'], [$s('caseStudies'), $s('fasterSupportSimpleRoutine'), '19/09/2026'],
        ]);
    }

    /** Sample courses (kole-react demo/pages/site/SiteCourses.tsx COURSES): n, category, level, hours, lessons, popular. */
    public const COURSES = [
        ['n' => 1, 'category' => 'backend', 'level' => 'beginner', 'hours' => 4, 'lessons' => 22, 'popular' => true],
        ['n' => 2, 'category' => 'frontend', 'level' => 'intermediate', 'hours' => 32, 'lessons' => 96, 'popular' => true],
        ['n' => 3, 'category' => 'backend', 'level' => 'beginner', 'hours' => 24, 'lessons' => 70, 'popular' => true],
        ['n' => 4, 'category' => 'database', 'level' => 'beginner', 'hours' => 18, 'lessons' => 54, 'popular' => false],
        ['n' => 5, 'category' => 'frontend', 'level' => 'beginner', 'hours' => 20, 'lessons' => 62, 'popular' => false],
        ['n' => 6, 'category' => 'backend', 'level' => 'intermediate', 'hours' => 28, 'lessons' => 80, 'popular' => false],
        ['n' => 7, 'category' => 'frontend', 'level' => 'beginner', 'hours' => 22, 'lessons' => 66, 'popular' => false],
        ['n' => 8, 'category' => 'database', 'level' => 'advanced', 'hours' => 16, 'lessons' => 44, 'popular' => false],
    ];

    /** Modules of the sample course: the minutes of each lesson. */
    public const MODULES = [[6, 8, 12, 9], [10, 14, 11, 16, 9], [12, 15, 18, 10, 14, 11], [13, 17, 12, 15], [9, 12, 10]];

    /*
     * Public exams website (kole-react demo/pages/site/SiteExams.tsx): the same sample data. The exams,
     * agencies and people are made up.
     */
    public const EXAM_STATES = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];

    public const EXAM_REGIONS = ['national', 'southeast', 'south', 'north', 'northeast', 'midwest'];

    /** News (title `n{n}` and summary `s{n}` in pages.siteExams.texts). */
    public const EXAM_NEWS = [
        ['n' => 1, 'uf' => 'SP', 'region' => 'southeast', 'date' => '08/12/2026', 'vacancies' => 320, 'city' => 'Itaquara'],
        ['n' => 2, 'uf' => 'MG', 'region' => 'southeast', 'date' => '07/12/2026', 'vacancies' => 40, 'city' => null],
        ['n' => 3, 'uf' => 'PR', 'region' => 'south', 'date' => '06/12/2026', 'vacancies' => 210, 'city' => null],
        ['n' => 4, 'uf' => 'BA', 'region' => 'northeast', 'date' => '05/12/2026', 'vacancies' => 0, 'city' => null],
        ['n' => 5, 'uf' => 'DF', 'region' => 'midwest', 'date' => '04/12/2026', 'vacancies' => 85, 'city' => null],
        ['n' => 6, 'uf' => 'AM', 'region' => 'north', 'date' => '03/12/2026', 'vacancies' => 0, 'city' => null],
        ['n' => 7, 'uf' => 'RS', 'region' => 'south', 'date' => '02/12/2026', 'vacancies' => 18, 'city' => 'Porto Sereno'],
        ['n' => 8, 'uf' => 'BR', 'region' => 'national', 'date' => '01/12/2026', 'vacancies' => 1200, 'city' => null],
    ];

    /** Roles with a ranking: the exam (proper name) and the role (`role{n}`); `upcoming` = exam not held yet. */
    public const EXAM_POSITIONS = [
        ['id' => 1, 'exam' => 'TCE 2026', 'role' => 1, 'region' => 'southeast', 'candidates' => 3214, 'date' => '15/03/2027', 'upcoming' => true],
        ['id' => 2, 'exam' => 'Prefeitura de Itaquara 2026', 'role' => 2, 'region' => 'southeast', 'candidates' => 1326, 'date' => '23/11/2026', 'upcoming' => false],
        ['id' => 3, 'exam' => 'Saneamento 2026', 'role' => 3, 'region' => 'south', 'candidates' => 842, 'date' => '16/11/2026', 'upcoming' => false],
        ['id' => 4, 'exam' => 'Agência Reguladora 2027', 'role' => 4, 'region' => 'midwest', 'candidates' => 0, 'date' => null, 'upcoming' => false],
        ['id' => 5, 'exam' => 'Universidade Estadual 2026', 'role' => 5, 'region' => 'northeast', 'candidates' => 2051, 'date' => '09/11/2026', 'upcoming' => false],
        ['id' => 6, 'exam' => 'Concurso Unificado 2026', 'role' => 6, 'region' => 'national', 'candidates' => 9870, 'date' => '26/10/2026', 'upcoming' => false],
    ];

    /** Subjects of the ranked exam: acronym => key of the name. */
    public const EXAM_MODULES = ['LP' => 'portuguese', 'RL' => 'logic', 'INF' => 'computing', 'CE' => 'specific'];

    public const EXAM_CANDIDATES = ['Ana Ribeiro', 'Bruno Carvalho', 'Carla Mendes', 'Diego Martins', 'Elisa Rocha', 'Fábio Nunes', 'Gabriela Lima', 'Henrique Dias', 'Isabela Costa', 'João Pereira'];

    /** The five open scores of the ranking: total (of 100) and the % in each subject. */
    public const EXAM_TOP_SCORES = [
        ['total' => 92, 'modules' => [95, 90, 85, 93.33]],
        ['total' => 89, 'modules' => [90, 95, 80, 88.33]],
        ['total' => 87, 'modules' => [85, 85, 90, 88.33]],
        ['total' => 85, 'modules' => [90, 75, 85, 86.67]],
        ['total' => 84, 'modules' => [80, 85, 90, 83.33]],
    ];

    /** Flashcard decks (title `d{n}`); author null = the site's team. */
    public const EXAM_DECKS = [
        ['n' => 1, 'module' => 'portuguese', 'cards' => 120, 'preview' => false, 'ai' => false, 'author' => null],
        ['n' => 2, 'module' => 'constitutional', 'cards' => 86, 'preview' => true, 'ai' => true, 'author' => 'marina.estuda'],
        ['n' => 3, 'module' => 'logic', 'cards' => 64, 'preview' => false, 'ai' => false, 'author' => 'prof.lucas'],
        ['n' => 4, 'module' => 'computing', 'cards' => 45, 'preview' => true, 'ai' => false, 'author' => 'ana_concursos'],
        ['n' => 5, 'module' => 'administrative', 'cards' => 98, 'preview' => false, 'ai' => true, 'author' => null],
        ['n' => 6, 'module' => 'publicAccounting', 'cards' => 72, 'preview' => true, 'ai' => false, 'author' => 'rafa.contabil'],
    ];

    /** The menu of the public exams website (its own sections in the template's frame). */
    public static function examsNav(): array
    {
        $x = fn (string $k) => t('pages.siteExams.texts.'.$k);

        return [['label' => $x('exams'), 'route' => '/site/exams'], ['label' => $x('news'), 'route' => '/site/exams/news'], ['label' => $x('ranking'), 'route' => '/site/exams/ranking'],
            ['label' => $x('flashcards'), 'route' => '/site/exams/flashcards'], ['label' => t('pages.site.texts.contact'), 'route' => '/site/contact']];
    }

    /** An HTML element whose parts are escaped text or HtmlString: tag('p', 'a', link('/x', 'b')). */
    public static function tag(string $tag, mixed ...$parts): \Illuminate\Support\HtmlString
    {
        $inner = implode('', array_map(fn ($p) => $p instanceof \Illuminate\Contracts\Support\Htmlable ? $p->toHtml() : e($p), $parts));

        return new \Illuminate\Support\HtmlString("<{$tag}>{$inner}</{$tag}>");
    }

    public static function link(string $href, string $text): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString('<a href="'.e($href).'">'.e($text).'</a>');
    }

    /** Several pieces of HTML side by side. */
    public static function join(\Illuminate\Contracts\Support\Htmlable ...$parts): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString(implode('', array_map(fn ($p) => $p->toHtml(), $parts)));
    }

    /** The "questions? talk to us" paragraph that closes the legal pages. */
    public static function legalContact(): \Illuminate\Support\HtmlString
    {
        return self::tag('p', t('pages.site.texts.questions2'), self::link('/site/contact', t('pages.site.texts.talkUs2')), t('pages.site.texts.writeContatoSuamarcaCom'));
    }
}
