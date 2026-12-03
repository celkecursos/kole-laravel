{{-- a click fires kl-event-click / kl-day-click (or an event with href opens it) --}}
<x-kole::calendar label="Agenda" :events="sample_events()" view="month" day-click />
