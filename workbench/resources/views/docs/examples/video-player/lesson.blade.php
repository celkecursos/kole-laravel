<div class="demo-stack" data-demo-lesson>
    {{-- resume-key: continues where the person stopped (one key per lesson); kl-video-ended marks it watched (workbench.js) --}}
    <x-kole::video-player title="Aula 3: Instalar o Composer" src="/workbench-assets/media/video-sample.mp4" poster="/workbench-assets/media/video-sample.jpg"
                          resume-key="exemplo-aula-3" :speeds="[0.75, 1, 1.25, 1.5, 1.75, 2]" />
    <div class="demo-line">
        <span class="demo-contents" data-demo-lesson-status="pending"><x-kole::badge color="neutral" label="Em andamento" /></span>
        <span class="demo-contents" data-demo-lesson-status="done" hidden><x-kole::badge color="success" label="Aula assistida" icon="circle-check" /></span>
        <x-kole::button label="Próxima aula" icon="arrow-right" icon-position="right" disabled data-demo-lesson-next />
    </div>
</div>
