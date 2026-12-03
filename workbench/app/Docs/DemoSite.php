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
