{{--
    kole-react demo/pages/site/CourseHtml.tsx: the course's sales page written in HTML (in the site,
    each course has its own HTML saved by the admin and the page prints it with {!! !!}). Same class
    names as the site's HTML, styled by course-html.css; course-html.js runs the FAQ and countdown.
    $countdown: the sample with the sign-up countdown (red) or without it (blue, release dates).
--}}
@php
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => t('pages.siteCourses.texts.'.$k, $v);
    $releases = $countdown ? [8 => '2026-08-03'] : [4 => '2026-07-06', 5 => '2026-07-13', 6 => '2026-07-20', 7 => '2026-08-03'];
    $date = fn (string $iso) => date(app()->getLocale() === 'en' ? 'm/d/Y' : 'd/m/Y', strtotime($iso));
    $money = fn (float $v) => Format::currency($v);
@endphp
<div class="demo-course-html" data-wb-course-html>
<div class="course-wrapper">
  <div class="course-container">
    <div class="course-video-wrapper">
      <div class="course-video-ratio">
        <video controls preload="none" poster="/workbench-assets/media/video-sample.jpg" src="/workbench-assets/media/video-sample.mp4" aria-label="{{ $x('presentationVideo') }}"></video>
      </div>
    </div>
    <div class="course-text-wrapper">
      @if ($countdown)
      {{-- the deadline (in 3 days, at the end of the day) is set in the browser: data-wb-deadline-days --}}
      <div class="course-countdown" data-wb-deadline-days="3" data-label="{{ $x('hCountdown') }}" data-expired="{{ $x('hExpired') }}" data-units="{{ $x('hUnits') }}"></div>
      @endif
      <h1 class="{{ $countdown ? 'course-title-red' : 'course-title-blue' }}">{{ $x('c1') }}</h1>
      <p class="course-subtitle">{{ $x('hSubtitle') }}</p>
      <div class="course-price">
        <div class="course-price-installment">
          @if ($countdown)<span class="course-old-price">{{ $money(397) }}</span>@endif
          <span class="course-price-number-installment">{{ $x('hInstallments', ['n' => 12]) }}</span>
          <span class="course-value-installment">{{ $money($countdown ? 24.75 : 29.7) }}</span>
        </div>
        <div class="course-price-full">{{ $x('hCash', ['price' => $money($countdown ? 297 : 356.4)]) }}</div>
      </div>
      <div class="course-button-wrapper">
        <a href="{{ url('/site/contact') }}">{{ $x('hEnroll') }}</a>
      </div>
    </div>
  </div>
</div>

<section class="course-content-section">
  <h2 class="course-content-title">{{ $x('courseContent') }}</h2>
  <div class="course-content-container">
    <div class="course-content-grid">
      @foreach (range(1, 8) as $n)
      <div class="course-content-item">
        <div class="course-content-header">
          <h3 class="course-content-title-item">{{ $x('hm'.$n) }}</h3>
          <span class="course-content-module">{{ $x('hModule', ['n' => $n]) }}</span>
        </div>
        <p class="course-content-paragraph">{{ $x('ht'.$n) }}</p>
        @isset($releases[$n])<p class="course-price-full">{{ $x('hRelease', ['date' => $date($releases[$n])]) }}</p>@endisset
      </div>
      @endforeach
    </div>
  </div>
</section>

<section class="acordeon-content-section">
  <h2 class="acordeon-content-title">{{ $x('faq') }}</h2>
  <div class="acordeon-content-container">
    <div class="accordion-wrapper">
      @foreach (range(1, 5) as $n)
      <button type="button" class="accordion-button" aria-expanded="false" aria-controls="course-faq-{{ $n }}" id="course-faq-button-{{ $n }}">
        <span>{{ $x('faqQ'.$n) }}</span>
      </button>
      <div id="course-faq-{{ $n }}" class="accordion-panel hidden" aria-labelledby="course-faq-button-{{ $n }}" role="region">
        <p>{{ $x('faqA'.$n) }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>
</div>
