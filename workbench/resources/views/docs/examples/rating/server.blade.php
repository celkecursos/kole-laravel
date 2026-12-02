{{-- action: each choice goes to the server (POST JSON {value}); the rating waits showing busy-text,
     and the "message" of the answer becomes the toast. Without action: the kl-rating event. --}}
<x-kole::rating label="Avalie o atendimento" :value="0" :action="route('examples.rating')" busy-text="Enviando sua nota..." />
