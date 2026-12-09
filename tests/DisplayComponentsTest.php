<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Css;
use Celke\Kole\Format;
use Celke\Kole\Video;

/** Batch 1: display components, money and the currency field. */
class DisplayComponentsTest extends TestCase
{
    public function test_css_vars_only_let_plain_values_through(): void
    {
        $this->assertSame('width:12rem;--gir-tam:2rem', Css::vars(['width' => '12rem', '--gir-tam' => '2rem']));
        $this->assertSame('', Css::vars(['background' => 'red']));
        $this->assertSame('', Css::vars(['--x' => 'url(javascript:alert(1))']));
        $this->assertSame('', Css::vars(['--x' => '1px;color:red']));
        $this->assertSame('', Css::vars(['--x' => '"a"']));
        $this->assertSame('', Css::attr(['width' => null]));
        $this->assertSame('data-kl-vars="aspect-ratio:16 / 9"', Css::attr(['aspect-ratio' => '16 / 9']));
    }

    public function test_format_currency_like_kole_react(): void
    {
        $nbsp = "\u{00A0}";
        $this->assertSame("R\${$nbsp}1.234,50", Format::currency(1234.5));
        $this->assertSame("−US\${$nbsp}80,00", Format::currency(-80, currency: 'USD'));
        $this->assertSame("+€{$nbsp}10,00", Format::currency(10, true, currency: 'EUR'));
        $this->assertSame("R\${$nbsp}0,00", Format::currency(-0.001));
        $this->assertSame("R\${$nbsp}1,3 mi", Format::currency(1250000, compact: true));
        $this->assertSame('12,5%', Format::percent(12.5));
        $this->assertSame(1234.56, Format::parseCurrency('1.234,56'));
        $this->assertSame(1234.5, Format::parseCurrency('1234.5'));
        $this->assertNull(Format::parseCurrency(''));
    }

    public function test_money_direction_currency_and_mask(): void
    {
        $html = $this->render('<x-kole::money :value="8900" type="income" strong />');
        $this->assertStringContainsString('kl-money--income', $html);
        $this->assertStringContainsString('+R$', $html);

        $html = $this->render('<x-kole::money :value="320" currency="USD" type="expense" />');
        $this->assertStringContainsString('kl-money--expense', $html);
        $this->assertStringContainsString('−US$', $html);
        $this->assertStringContainsString('US$ ••••', $html);

        $html = $this->render('<x-kole::money :value="89.5" currency="EUR" :hidden="true" />');
        $this->assertStringContainsString('is-hidden', $html);
        $this->assertStringContainsString('data-kl-money-fixed', $html);
        $this->assertStringNotContainsString('kl-money--income', $this->render('<x-kole::money :value="10" type="neutral" />'));
    }

    public function test_amounts_area_and_eye_button(): void
    {
        $html = $this->render('<x-kole::amounts storage-key="saldo" hidden><x-kole::money :value="1" /><x-kole::hide-amounts-button /></x-kole::amounts>');
        $this->assertStringContainsString('data-kl-amounts="saldo"', $html);
        $this->assertStringContainsString('data-kl-amounts-hidden', $html);
        $this->assertStringContainsString('data-kl-amounts-toggle', $html);
        $this->assertStringContainsString('aria-label="Ocultar valores"', $html);
    }

    public function test_currency_field_sends_the_number(): void
    {
        $html = $this->render('<x-kole::currency-field name="price" label="Preço" :value="1250.9" />');
        $this->assertStringContainsString('value="1.250,90"', $html);
        $this->assertStringContainsString('type="hidden" name="price" value="1250.90"', $html);
        $this->assertStringContainsString('data-kl-currency-field', $html);
        $this->assertStringContainsString('>R$</span>', $html);

        $html = $this->render('<x-kole::currency-field name="usd" currency="USD" />');
        $this->assertStringContainsString('>US$</span>', $html);
        $this->assertStringContainsString('name="usd" value=""', $html);

        $this->assertStringContainsString('>€</span>', $this->render('<x-kole::currency-field name="eur" currency="EUR" value="89,5" />'));
        $this->assertStringContainsString('value="89.50"', $this->render('<x-kole::currency-field name="eur" currency="EUR" value="89,5" />'));
    }

    public function test_currency_field_keeps_the_submitted_value(): void
    {
        $this->app['session']->put('_old_input', ['price' => '99.90']);
        $this->app['request']->setLaravelSession($this->app['session.store']);

        $html = $this->render('<x-kole::currency-field name="price" :value="10" />');
        $this->assertStringContainsString('value="99,90"', $html);
        $this->assertStringContainsString('name="price" value="99.90"', $html);
    }

    public function test_sizes_go_through_data_kl_vars_never_style(): void
    {
        $html = $this->render(
            '<x-kole::skeleton width="12rem" /><x-kole::spinner size="3rem" /><x-kole::progress :value="40" :milestones="[50]" />'.
            '<x-kole::image src="/a.png" alt="" ratio="1 / 1" /><x-kole::avatar name="Ana Lima" size="3rem" />'.
            '<x-kole::rating label="Nota" :value="3.5" read-only /><x-kole::stat label="X" :value="1" color="var(--success-solid)" />'
        );
        $this->assertStringNotContainsString('style=', $html);
        $this->assertStringContainsString('data-kl-vars="width:12rem;height:1rem"', $html);
        $this->assertStringContainsString('data-kl-vars="--gir-tam:3rem"', $html);
        $this->assertStringContainsString('data-kl-vars="--prog-pct:40%"', $html);
        $this->assertStringContainsString('data-kl-vars="left:50%"', $html);
        $this->assertStringContainsString('data-kl-vars="--aval-pct:50%"', $html);
        $this->assertStringContainsString('data-kl-vars="--av-size:3rem"', $html);
        $this->assertStringContainsString('data-kl-vars="--ind-cor:var(--success-solid)"', $html);
    }

    public function test_stat_change_and_link(): void
    {
        $html = $this->render('<x-kole::stat label="Pedidos" :value="1284" :change="-3.5" good-change="low" href="/pedidos" />');
        $this->assertStringContainsString('1.284', $html);
        $this->assertStringContainsString('is-good', $html);
        $this->assertStringContainsString('3,50%', $html);
        $this->assertStringContainsString('href="/pedidos"', $html);
    }

    public function test_rating_field_has_radios_and_messages(): void
    {
        $html = $this->render('<x-kole::rating name="nota" label="Atendimento" :value="4" step="0.5" clearable :messages="[\'A\', \'B\', \'C\', \'D\', \'E\']" />');
        $this->assertStringContainsString('data-kl-rating="0.5"', $html);
        $this->assertMatchesRegularExpression('/name="nota" value="4" checked/', $html);
        $this->assertStringContainsString('value="4.5"', $html);
        $this->assertStringContainsString('>D</span>', $html);
        $this->assertStringContainsString('data-kl-rating-clear', $html);
    }

    public function test_list_item_link_and_checkbox(): void
    {
        $html = $this->render('<x-kole::list><x-kole::list-item title="Relatório" icon="file-text" href="/r" active>Hoje</x-kole::list-item><x-kole::list-item checkbox="box" name="n[]" value="email" :checked="true">E-mail</x-kole::list-item></x-kole::list>');
        $this->assertStringContainsString('<ul', $html);
        $this->assertMatchesRegularExpression('#href="/r"\s+aria-current="page"#', $html);
        $this->assertStringContainsString('kl-list-desc', $html);
        $this->assertMatchesRegularExpression('/type="checkbox" class="kl-list-brand"\s+name="n\[\]"\s+value="email" checked/', $html);
    }

    public function test_simple_display_components(): void
    {
        $html = $this->render(
            '<x-kole::details label="CPF" /><x-kole::chip field="Situação" label="Ativo" remove-href="/x" />'.
            '<x-kole::license-plate number="qbx-7h42" uf="sc" /><x-kole::quote author="Autor" source="Livro">Texto</x-kole::quote>'.
            '<x-kole::close-button /><x-kole::collapsible id="f">x</x-kole::collapsible><x-kole::code-block language="php" :code="$snippet" />',
            ['snippet' => 'if ($a < $b) {}']
        );
        $this->assertStringContainsString('kl-details-value">—', $html);
        $this->assertStringContainsString('aria-label="Remover Situação: Ativo"', $html);
        $this->assertStringContainsString('QBX-7H42', $html);
        $this->assertStringContainsString('em <cite>Livro</cite>', $html);
        $this->assertStringContainsString('aria-label="Fechar"', $html);
        $this->assertMatchesRegularExpression('/id="f" class="kl-collapsible"\s+inert/', $html);
        $this->assertStringContainsString('if ($a &lt; $b) {}', $html);
        $this->assertStringContainsString('class="language-php"', $html);
    }

    public function test_domain_fields_and_error_screen(): void
    {
        $html = $this->render('<x-kole::state-field name="uf" label="Estado" value="SC" />');
        $this->assertStringContainsString('SC — Santa Catarina', $html);
        $this->assertMatchesRegularExpression('/value="SC"\s+selected/', $html);
        $this->assertStringContainsString('Jurídica', $this->render('<x-kole::person-type-field name="tipo" label="Tipo" />'));

        $html = $this->render('<x-kole::error-screen code="404" title="Não encontrada" icon="map" brand>Texto</x-kole::error-screen>');
        $this->assertStringContainsString('Sistema Teste', $html);
        $this->assertStringContainsString('Erro 404: ', $html);
    }

    public function test_card_list_empty_and_cells(): void
    {
        $this->assertStringContainsString('Nada aqui', $this->render('<x-kole::card-list :empty="true" empty-title="Nada aqui" />'));
        $html = $this->render('<x-kole::card-list label="Produtos" min-width="18rem"><div>a</div></x-kole::card-list>');
        $this->assertStringContainsString('kl-card-list--cells', $html);
        $this->assertStringContainsString('data-kl-vars="--kl-cards-min:18rem"', $html);
    }

    public function test_photo_frame_gallery_and_fallbacks(): void
    {
        $html = $this->render('<x-kole::photo name="Ana" :photos="$photos" zoomable id="g" />', ['photos' => ['https://x.test/a.jpg', ['url' => 'https://x.test/b.jpg', 'name' => 'perfil.jpg', 'size' => 2048]]]);
        $this->assertStringContainsString('kl-photo kl-photo--md', $html);
        $this->assertStringContainsString('alt="Fotografia de Ana"', $html);
        $this->assertStringContainsString('data-kl-open="g"', $html);
        $this->assertSame(2, substr_count($html, 'data-kl-gallery-item'));
        $this->assertStringContainsString('data-kl-gallery-name="perfil.jpg"', $html);
        $this->assertStringContainsString('data-kl-gallery-step="1"', $html);

        // no photo: initials avatar; javascript: URLs are refused like an empty one
        $html = $this->render('<x-kole::photo name="Bruno Lima" photos="javascript:alert(1)" zoomable />');
        $this->assertStringContainsString('kl-avatar', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('data-kl-gallery', $html);
    }

    public function test_progress_format_text_or_function(): void
    {
        $text = $this->render('<x-kole::progress :value="70" show-value="end" format="7/10" />');
        $this->assertStringContainsString('7/10', $text);

        $fn = $this->render(<<<'BLADE'
            <x-kole::progress :value="312" :max="2000" show-value="end" :format="fn ($v, $m) => $v.' de '.$m" />
            BLADE);
        $this->assertStringContainsString('<span class="kl-progress-value" aria-hidden="true">312 de 2000</span>', $fn);
        $this->assertStringContainsString('aria-valuetext="312 de 2000"', $fn);
    }

    public function test_permission_matrix_role_header_has_no_whitespace(): void
    {
        // a space between the inline spans widened the columns (1–3 px) against kole-react
        $html = $this->render(<<<'BLADE'
            <x-kole::permission-matrix
                :roles="[['id' => 'admin', 'name' => 'Admin', 'locked' => true], ['id' => 'teacher', 'name' => 'Professor']]"
                :groups="[['id' => 'users', 'label' => 'Usuários', 'permissions' => [['id' => 'users.view', 'label' => 'Listar']]]]" />
            BLADE);

        $this->assertMatchesRegularExpression('#<th scope="col" class="kl-perm-role"><span>Admin</span><span class="kl-perm-lock"[^>]*>#', $html);
        $this->assertStringContainsString('<th scope="col" class="kl-perm-role"><span>Professor</span></th>', $html);
    }

    public function test_vimeo_player_url_like_kole_react(): void
    {
        $this->assertSame('https://player.vimeo.com/video/123456789?dnt=1', Video::vimeoPlayerUrl('123456789'));
        $this->assertSame('https://player.vimeo.com/video/123456789?dnt=1', Video::vimeoPlayerUrl('https://vimeo.com/123456789'));
        $this->assertSame('https://player.vimeo.com/video/123456789?h=abc123def&dnt=1', Video::vimeoPlayerUrl('https://vimeo.com/123456789/abc123def'));
        $this->assertSame('https://player.vimeo.com/video/42?dnt=1', Video::vimeoPlayerUrl('https://vimeo.com/channels/staffpicks/42'));
        // the player's own address (what the CLMS saves) stays as it is
        $this->assertSame('https://player.vimeo.com/video/42?h=ff00aa&badge=0', Video::vimeoPlayerUrl('https://player.vimeo.com/video/42?h=ff00aa&badge=0'));
        $this->assertSame('/media/stand-in.html', Video::vimeoPlayerUrl('/media/stand-in.html'));
        $this->assertNull(Video::vimeoPlayerUrl('javascript:alert(1)'));
        $this->assertNull(Video::vimeoPlayerUrl('https://vimeo.com/about'));
        $this->assertNull(Video::vimeoPlayerUrl(''));
        $this->assertTrue(Video::isVimeo('https://vimeo.com/1'));
        $this->assertTrue(Video::isVimeo('https://player.vimeo.com/video/1'));
        $this->assertFalse(Video::isVimeo('https://bucket.s3.amazonaws.com/vimeo.com/a.mp4'));
    }

    public function test_video_player_vimeo_mode(): void
    {
        // a vimeo.com src turns on the Vimeo mode by itself; no resume key: the address goes in src
        $html = $this->render('<x-kole::video-player title="Aula 1" src="https://vimeo.com/123456789" :start-at="90" autoplay />');
        $this->assertStringContainsString('data-kl-video="vimeo"', $html);
        $this->assertStringContainsString('kl-video--embed', $html);
        $this->assertStringContainsString('src="https://player.vimeo.com/video/123456789?dnt=1&amp;autoplay=1#t=90s"', $html);
        $this->assertStringContainsString('title="Aula 1"', $html);
        $this->assertStringNotContainsString('<video', $html);
        $this->assertStringNotContainsString('kl-video-bar', $html);

        // with resumeKey the script sets the address (it knows where the person stopped)
        $resume = $this->render('<x-kole::video-player provider="vimeo" src="/stand-in.html" resume-key="aula-1" />');
        $this->assertStringContainsString('data-kl-video-src="/stand-in.html"', $resume);
        $this->assertStringContainsString('data-resume-key="aula-1"', $resume);
        $this->assertStringContainsString('data-kl-video-restart', $resume);

        // nothing to play: the error message, no iframe
        $bad = $this->render('<x-kole::video-player provider="vimeo" src="javascript:alert(1)" />');
        $this->assertStringNotContainsString('<iframe', $bad);
        $this->assertStringContainsString('kl-video-error', $bad);

        // S3 (native) stays the <video>
        $native = $this->render('<x-kole::video-player provider="native" src="https://bucket.s3.amazonaws.com/a.mp4" />');
        $this->assertStringContainsString('<video', $native);
        $this->assertStringNotContainsString('data-kl-video="vimeo"', $native);
    }

    public function test_attributes_built_in_php_are_escaped(): void
    {
        // a JSON value in an item's `attributes` must stay one attribute (Laravel's bag only turns " into \")
        $menu = $this->render('<x-kole::dropdown-menu label="Ações" :items="$items" />', ['items' => [
            ['id' => 'archive', 'label' => 'Arquivar', 'attributes' => ['data-fields' => json_encode(['id' => 2]), 'data-on' => true, 'data-off' => false]],
        ]]);
        $this->assertStringContainsString('data-fields="{&quot;id&quot;:2}"', $menu);
        $this->assertStringNotContainsString('\"', $menu);
        $this->assertStringContainsString('data-on', $menu);
        $this->assertStringNotContainsString('data-off', $menu);

        $list = $this->render('<x-kole::lesson-list :modules="$modules" />', ['modules' => [[
            'id' => 'm1', 'title' => 'Módulo', 'lessons' => [[
                'id' => 1, 'title' => 'Aula', 'action' => ['label' => 'Zerar', 'icon' => 'rotate-ccw', 'attributes' => ['data-x' => '"><script>']],
            ]],
        ]]]);
        $this->assertStringContainsString('data-x="&quot;&gt;&lt;script&gt;"', $list);
        $this->assertStringNotContainsString('"><script>', $list);
    }

    public function test_qa_list_answer_with_file_and_own_action(): void
    {
        $html = $this->render('<x-kole::qa-list :questions="$q" answer-action="/answers" answer-field="content" answer-file=".pdf,.zip" />', ['q' => [
            ['id' => 7, 'title' => 'Dúvida', 'text' => 'Texto', 'author' => ['name' => 'Ana'], 'date' => 'ontem', 'answerAction' => '/aula/1/responder/7'],
            ['id' => 8, 'title' => 'Outra', 'text' => 'Texto', 'author' => ['name' => 'Bia'], 'date' => 'ontem'],
        ]]);
        $this->assertStringContainsString('action="/aula/1/responder/7"', $html);
        $this->assertStringContainsString('action="/answers"', $html);
        $this->assertStringContainsString('enctype="multipart/form-data"', $html);
        $this->assertStringContainsString('name="content"', $html);
        $this->assertMatchesRegularExpression('/<input type="file" class="kl-qa-file" name="file"\s+accept="\.pdf,\.zip"/', $html);

        $plain = $this->render('<x-kole::qa-list :questions="$q" answer-action="/answers" />', ['q' => [
            ['id' => 7, 'title' => 'Dúvida', 'text' => 'Texto', 'author' => ['name' => 'Ana'], 'date' => 'ontem'],
        ]]);
        $this->assertStringContainsString('name="text"', $plain);
        $this->assertStringNotContainsString('type="file"', $plain);
        $this->assertStringNotContainsString('multipart', $plain);
    }

    public function test_password_requirements_list(): void
    {
        $policy = ['min' => 8, 'max' => 50, 'requireLowercase' => true, 'requireUppercase' => true, 'requireDigit' => true, 'requireSymbol' => true, 'symbols' => '#%+:$@&'];
        $html = $this->render('<x-kole::password-field name="password" requirements :policy="$policy" />', ['policy' => $policy]);
        $this->assertStringContainsString('data-kl-reqs="campo-password"', $html);
        foreach (['length', 'lowercase', 'uppercase', 'digit', 'symbol', 'latin'] as $key) {
            $this->assertStringContainsString('data-kl-req="'.$key.'"', $html);
        }
        $this->assertStringContainsString('Use de 8-50 caracteres', $html);
        $this->assertStringContainsString('Um símbolo: #%+:$@&amp;', $html);
        $this->assertStringContainsString('Apenas alfabeto latino', $html);
        // the policy goes to the script (validation), with max and symbols
        $this->assertStringContainsString('&quot;max&quot;:50', $html);
        $this->assertStringNotContainsString('data-kl-strength', $html);

        // without symbols: no "Latin alphabet" item, generic symbol text; without requirements: no list
        $plain = $this->render('<x-kole::password-field name="password" requirements :policy="[\'min\' => 10, \'requireSymbol\' => true]" />');
        $this->assertStringContainsString('Pelo menos 10 caracteres', $plain);
        $this->assertStringContainsString('>Um símbolo<', $plain);
        $this->assertStringNotContainsString('data-kl-req="latin"', $plain);
        $this->assertStringNotContainsString('data-kl-reqs', $this->render('<x-kole::password-field name="password" strength />'));
    }

    public function test_video_player_resume_at_from_the_app(): void
    {
        // native: the saved position goes to the script, which prefers it to the browser's
        $native = $this->render('<x-kole::video-player src="/a.mp4" resume-key="aula-1" :resume-at="86" />');
        $this->assertStringContainsString('data-resume-at="86"', $native);
        $this->assertStringContainsString('data-resume-key="aula-1"', $native);

        // vimeo: even without resumeKey, the script sets the address (to add #t=)
        $vimeo = $this->render('<x-kole::video-player provider="vimeo" src="/stand-in.html" :resume-at="12.5" />');
        $this->assertStringContainsString('data-resume-at="12.5"', $vimeo);
        $this->assertStringContainsString('data-kl-video-src="/stand-in.html"', $vimeo);

        // 0 is a value (started over); null is "nothing saved"
        $this->assertStringContainsString('data-resume-at="0"', $this->render('<x-kole::video-player src="/a.mp4" :resume-at="0" />'));
        $this->assertStringNotContainsString('data-resume-at', $this->render('<x-kole::video-player src="/a.mp4" :resume-at="null" />'));
    }

    public function test_list_item_link_attributes_go_on_the_link(): void
    {
        $html = $this->render('<x-kole::list><x-kole::list-item href="/apostila" :link-attributes="[\'rel\' => \'sponsored nofollow\', \'target\' => \'_blank\']">Apostila</x-kole::list-item></x-kole::list>');
        $this->assertMatchesRegularExpression('#<a class="kl-list-body kl-list-body--action" href="/apostila"\s+rel="sponsored nofollow" target="_blank">#', $html);
        $this->assertStringNotContainsString('<li class="kl-list-item" rel', $html);
    }

    public function test_search_input_hidden_fields_and_clear_button(): void
    {
        $html = $this->render('<x-kole::search-input action="/blog" value="enfermeiro" :hidden="[\'regiao\' => \'sul\', \'vazio\' => \'\']" clearable />');
        $this->assertStringContainsString('<input type="hidden" name="regiao" value="sul">', $html);
        $this->assertStringNotContainsString('name="vazio"', $html);
        // the × goes to the same address without the term, keeping the filter
        $this->assertStringContainsString('<a class="kl-search-input-clear" href="/blog?regiao=sul"', $html);

        // nothing typed: no × (clearing an empty field does nothing)
        $this->assertStringNotContainsString('kl-search-input-clear', $this->render('<x-kole::search-input clearable />'));
    }

    public function test_section_header_title_id(): void
    {
        $html = $this->render('<x-kole::section-header title="Novidades" title-id="novidades" />');
        $this->assertMatchesRegularExpression('#<h2 class="kl-header-section-title"\s+id="novidades"\s*>Novidades</h2>#', $html);
        $this->assertStringNotContainsString(' id=', $this->render('<x-kole::section-header title="Novidades" />'));
    }

    public function test_checkbox_label_from_the_slot(): void
    {
        $html = $this->render('<x-kole::checkbox-field name="accept_terms" required>Aceito os <a href="/termos">Termos</a></x-kole::checkbox-field>');
        $this->assertStringContainsString('<span class="kl-check-label">Aceito os <a href="/termos">Termos</a><span class="kl-field-required"', $html);
    }
}

