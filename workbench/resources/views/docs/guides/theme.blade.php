@php
    $groups = [
        'Marca e texto' => ['--primary', '--primary-bg', '--primary-ink', '--accent-ink', '--navy', '--ink', '--t2', '--t3', '--t4'],
        'Superfícies e bordas' => ['--bg', '--surface', '--surf-2', '--surf-3', '--border', '--border-2'],
        'Severidades' => ['--success-solid', '--success-bg', '--warning-solid', '--warning-bg', '--danger-solid', '--danger-bg', '--info-solid', '--info-bg'],
        'Gráficos' => ['--chart-1', '--chart-2', '--chart-3', '--chart-4', '--chart-5', '--chart-6'],
    ];
@endphp
<x-guide-page guide="theme" icon="palette">
        <section class="doc-section" id="try">
            <h2 class="doc-section-title">Experimente</h2>
            <p class="doc-p">As amostras abaixo leem os tokens ao vivo: troque o tema e a densidade na barra do topo e veja as cores mudarem.</p>
        </section>
        <section class="doc-section" id="colors">
            <h2 class="doc-section-title">Cores</h2>

            @foreach ($groups as $group => $tokens)
                <h3 class="doc-example-title">{{ $group }}</h3>
                <div class="doc-tokens-grid">
                    @foreach ($tokens as $token)
                        <div class="doc-token">
                            {{-- the swatch color comes from the token itself, through data-kl-vars (no inline style) --}}
                            <span class="doc-token-swatch wb-swatch" {!! \Celke\Kole\Css::attr(['--wb-swatch' => 'var('.$token.')']) !!}></span>
                            <code class="doc-c">{{ $token }}</code>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </section>
        <section class="doc-section" id="brand">
            <h2 class="doc-section-title">Mudar a cor da marca</h2>
            <p class="doc-p">Redefina os tokens no CSS do app, que fica fora da camada <code class="doc-c">kole</code> e sempre vence. O tema escuro tem valores próprios, então redefina lá também:</p>
            @php $snippet8 = ':root {
  --primary: #0f766e;
  --primary-ink: #115e59;
}
[data-theme=\'dark\'] {
  --primary: #2dd4bf;
  --primary-ink: #5eead4;
}'; @endphp
            <x-kole::code-block language="css" :code="$snippet8" />
        </section>
        <section class="doc-section" id="preferences">
            <h2 class="doc-section-title">Tema e densidade no app</h2>
            <p class="doc-p">O padrão fica em <code class="doc-c">config/kole.php</code> (<code class="doc-c">theme</code>: system, light ou dark; <code class="doc-c">density</code>: compact, comfortable ou spacious). A pessoa troca pela barra do topo e a escolha fica no navegador, em <code class="doc-c">kl-preferences</code> (a mesma chave do kole-react). Em JavaScript:</p>
            @php $snippet9 = 'Kole.setTheme(\'dark\');
Kole.setDensity(\'compact\');
Kole.theme; // \'light\' | \'dark\' | \'system\''; @endphp
            <x-kole::code-block language="js" :code="$snippet9" />
        </section>
</x-guide-page>
