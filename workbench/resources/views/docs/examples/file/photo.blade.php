<div class="demo-line">
    <x-kole::photo name="Ana Paula Souza" photos="/workbench-assets/img/portrait-blue.svg" zoomable />
    {{-- several photos: arrows to page through --}}
    <x-kole::photo name="Carlos Lima" :photos="['/workbench-assets/img/portrait-green.svg', '/workbench-assets/img/portrait-amber.svg']" zoomable />
    {{-- no photo: the name's initials --}}
    <x-kole::photo name="Beatriz Rocha" size="sm" />
</div>
