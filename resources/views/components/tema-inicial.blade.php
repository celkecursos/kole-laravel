{{-- No <head>, ANTES do CSS: aplica tema e densidade antes da primeira pintura. --}}
@props(['tema' => null, 'densidade' => null])
{{ \Celke\Kole\Scripts::tema($tema, $densidade) }}
