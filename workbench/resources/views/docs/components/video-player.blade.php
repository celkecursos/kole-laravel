<x-doc-page slug="video-player">
    <x-slot:notes>
        <ul class="doc-list">
            <li>Usa o <code class="doc-c">&lt;video&gt;</code> do navegador (MP4, WebM), sem biblioteca externa: o arquivo vem do seu servidor ou do S3. Streaming adaptativo (HLS) não faz parte.</li>
            <li><code class="doc-c">resume-key</code> guarda no navegador onde a pessoa parou e continua dali na próxima vez, com a opção "Do início". Use uma chave por aula.</li>
            <li>Atalhos com o player em foco: espaço ou K (play/pausa), ← → (5 s), J L (10 s), ↑ ↓ (volume), M (som), F (tela cheia), C (legendas), &lt; &gt; (velocidade).</li>
            <li>No fim do vídeo, o elemento dispara <code class="doc-c">kl-video-ended</code> (marque a aula como assistida); durante, <code class="doc-c">kl-video-progress</code> com os segundos e a duração.</li>
            <li><code class="doc-c">provider="vimeo"</code> (ou um <code class="doc-c">src</code> do vimeo.com) mostra o player do Vimeo no mesmo quadro, com os controles do Vimeo; os eventos, <code class="doc-c">resume-key</code> e <code class="doc-c">start-at</code> continuam valendo (pelas mensagens do player, sem o SDK do Vimeo). Assim, cada aula escolhe se o vídeo vem do S3 ou do Vimeo.</li>
            <li>Com Content-Security-Policy: o Vimeo precisa de <code class="doc-c">frame-src https://player.vimeo.com</code>; o vídeo do S3, do endereço do bucket em <code class="doc-c">media-src</code>.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
