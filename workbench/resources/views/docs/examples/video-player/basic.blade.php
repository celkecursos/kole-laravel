{{-- the files are in the app (or on S3); here, the docs' sample video --}}
<x-kole::video-player title="Vídeo de exemplo" src="/workbench-assets/media/video-sample.mp4" poster="/workbench-assets/media/video-sample.jpg"
                      :tracks="[
                          ['src' => '/workbench-assets/media/video-sample.pt-BR.vtt', 'label' => 'Português', 'srcLang' => 'pt-BR', 'default' => true],
                          ['src' => '/workbench-assets/media/video-sample.en.vtt', 'label' => 'English', 'srcLang' => 'en'],
                      ]" />
