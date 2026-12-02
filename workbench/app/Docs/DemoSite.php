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
