<div class="demo-stack" data-demo-lesson>
    {{-- in the app: src="https://vimeo.com/123456789" (or the player's address saved in the lesson);
         here, a stand-in that speaks the same messages as Vimeo's player, so it works without internet --}}
    <x-kole::video-player provider="vimeo" title="Aula 4: Rotas e controllers" src="/workbench-assets/media/vimeo-player.html" resume-key="exemplo-aula-4" />
    <div class="demo-line">
        <span class="demo-contents" data-demo-lesson-status="pending"><x-kole::badge color="neutral" label="Em andamento" /></span>
        <span class="demo-contents" data-demo-lesson-status="done" hidden><x-kole::badge color="success" label="Aula assistida" icon="circle-check" /></span>
    </div>
</div>
