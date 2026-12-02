{{--
    In the <head>, BEFORE the CSS: applies theme and density before the first paint. Also prints the
    texts kole.js shows, in the app's language (JSON data, not code: works with a strict CSP).
--}}
@props(['theme' => null, 'density' => null])
{{ \Celke\Kole\Scripts::theme($theme, $density) }}
<script type="application/json" id="kl-messages">{!! \Celke\Kole\Messages::json() !!}</script>
