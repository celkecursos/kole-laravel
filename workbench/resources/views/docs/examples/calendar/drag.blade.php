{{-- drag to another day or time, or resize by the bottom edge: kl-event-change (and POST to change-action) --}}
<x-kole::calendar label="Agenda editável" :events="sample_events()" view="week" editable />
