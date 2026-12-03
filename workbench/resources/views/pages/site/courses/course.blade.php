{{-- kole-react demo/pages/site/SiteCourses.tsx (CoursePage): the sales page of a course --}}
@php
    use Workbench\App\Docs\DemoSite;
    use Illuminate\Support\HtmlString;
    $x = fn (string $k, array $v = []) => t('pages.siteCourses.texts.'.$k, $v);
    $course = DemoSite::COURSES[0];
    $title = $x('c'.$course['n']);
    $all = array_merge(...DemoSite::MODULES);
    $hours = (int) round(array_sum($all) / 60);
    $before = 0;
@endphp
<x-layouts.site :title="$title">
    <x-kole::hero-section :eyebrow-badge="$x($course['category']).' · '.$x($course['level'])" :title="$title" :description="$x('s'.$course['n'])">
        <x-slot:top>
            <x-kole::breadcrumb :items="[['label' => t('pages.site.texts.home'), 'route' => '/site', 'icon' => 'house'], ['label' => $x('courses'), 'route' => '/site/courses'], ['label' => $title]]" />
        </x-slot:top>
        <x-slot:aside>
            <div class="demo-site-hero-media">
                <div class="demo-site-hero-background" aria-hidden="true"></div>
                <x-site.img :legend="$x('presentationVideo')" ratio="16 / 9" class="demo-site-img--dark" />
            </div>
        </x-slot:aside>
        <div class="demo-line">
            <x-kole::button :label="$x('enroll')" size="large" severity="accent" href="/site/contact" />
            <x-kole::button :label="$x('seeContent')" size="large" severity="secondary" appearance="outline" href="#demo-course-content" />
        </div>
        <x-kole::stats-bar appearance="simple" :label="$x('courseFigures')" :items="[
            ['value' => (string) $course['hours'], 'label' => $x('hoursOfContent')],
            ['value' => (string) $course['lessons'], 'label' => $x('lessons')],
            ['value' => '3.400', 'suffix' => '+', 'label' => $x('students')],
            ['value' => '4,9', 'label' => $x('rating')],
        ]" />
    </x-kole::hero-section>

    <x-kole::site-section :label="$x('whatYouWillLearn')">
        <x-kole::section-header :title="$x('whatYouWillLearn')" />
        <div class="demo-site-grid demo-site-grid--340">
            @foreach (range(1, 6) as $n)
                <x-kole::feature-card format="horizontal" icon="check" :title="$x('learn'.$n)" />
            @endforeach
        </div>
    </x-kole::site-section>

    <div id="demo-course-content">
        <x-kole::site-section width="narrow" :label="$x('courseContent')">
            <x-kole::section-header :title="$x('courseContent')" :description="$x('courseContentDescription', ['modules' => count(DemoSite::MODULES), 'lessons' => count($all), 'hours' => $hours])" />
            <x-kole::accordion icon="more" :default-open-items="['0']">
                @foreach (DemoSite::MODULES as $i => $mins)
                    @php
                        $head = new HtmlString('<span class="demo-site-module-title">'.e($x('module'.($i + 1))).'<small>'
                            .e($x('moduleSummary', ['lessons' => count($mins), 'minutes' => array_sum($mins)])).'</small></span>');
                    @endphp
                    <x-kole::accordion-item :value="(string) $i" :title="$head">
                        <ol class="demo-site-lessons">
                            @foreach ($mins as $j => $m)
                                <li>
                                    <x-kole::icon name="play" />
                                    <span>{{ $x('lessonN', ['n' => $before + $j + 1]) }}</span>
                                    <small>{{ $x('minutes', ['n' => $m]) }}</small>
                                </li>
                            @endforeach
                        </ol>
                    </x-kole::accordion-item>
                    @php $before += count($mins); @endphp
                @endforeach
            </x-kole::accordion>
        </x-kole::site-section>
    </div>

    <x-kole::site-section spacing="wide" background="surface" :label="$x('investment')">
        <div class="demo-site-split demo-site-course-offer">
            <div class="demo-site-text">
                <x-kole::section-header :eyebrow="$x('investment')" :title="$x('fullAccess')" :description="$x('oneYearAccess')" />
                <p class="demo-site-guarantee"><x-kole::icon name="shield" />{{ $x('guarantee') }}</p>
            </div>
            <x-kole::pricing-card :name="$title" :description="$x('cashPrice')" price="297" featured :accent-label="$x('mostWantedBadge')"
                                  :items="array_map(fn ($n) => $x('include'.$n), range(1, 5))">
                <x-slot:action><x-kole::button :label="$x('enroll')" block size="large" severity="accent" href="/site/contact" /></x-slot:action>
            </x-kole::pricing-card>
        </div>
    </x-kole::site-section>

    <x-kole::site-section :label="$x('whatStudentsSay')">
        <x-kole::section-header :title="$x('whatStudentsSay')" />
        <div class="demo-site-grid demo-site-grid--320">
            @foreach ([1, 2, 3] as $n)
                <x-kole::testimonial-card :text="$x('testimonial'.$n)" :name="$x('studentName')" :role="$x('studentRole')" :rating="$n === 3 ? 4 : 5" />
            @endforeach
        </div>
    </x-kole::site-section>

    <x-kole::site-section width="narrow" :label="$x('faq')">
        <x-kole::section-header :title="$x('faq')" align="center" />
        <x-kole::accordion icon="more" :default-open-items="['0']">
            @foreach ([1, 2, 3, 4] as $i => $n)
                <x-kole::accordion-item :value="(string) $i" :title="$x('faqQ'.$n)">{{ $x('faqA'.$n) }}</x-kole::accordion-item>
            @endforeach
        </x-kole::accordion>
    </x-kole::site-section>

    <x-kole::site-section spacing="wide" :label="$x('readyToStart')">
        <x-kole::cta-banner :title="$x('readyToStart')" :description="$x('readyToStartText')">
            <x-slot:actions><x-kole::button :label="$x('enroll')" size="large" severity="accent" href="/site/contact" /></x-slot:actions>
        </x-kole::cta-banner>
    </x-kole::site-section>
</x-layouts.site>
