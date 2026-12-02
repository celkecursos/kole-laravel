{{-- kole-react demo/pages/advanced/Widgets.tsx --}}
@php
    use Celke\Kole\Format;

    $w = fn (string $k, array $v = []) => t('pages.widgets.texts.'.$k, $v);
    $s = fn (string $k) => t('pages.widgets.sections.'.$k);
    $brl = fn (float $v) => Format::currency($v);
    $people = [['Ana Pereira', '#1f5fe0', 'São Paulo'], ['Bruno Lima', '#e8590c', 'Recife'], ['Carla Dias', '#15803d', 'Curitiba'], ['Diego Rocha', '#7c3aed', 'Belém'], ['Elisa Moura', '#0b72aa', 'Porto Alegre']];
    $photo = fn (int $i) => portrait($people[$i][1], mb_substr($people[$i][0], 0, 1));
    $tasks = [
        [tc('Página de tarefas do novo modelo'), '12h43', tc('Hoje'), 'primary'], [tc('Corrigir a interface do novo modelo'), '11h25', tc('Amanhã'), 'accent'],
        [tc('Preparar os requisitos'), '09h56', tc('Hoje'), 'primary'], [tc('Trocar o estilo do painel'), '08h15', tc('Hoje'), 'primary'],
        [tc('Atualizar o tema de cores'), '16h20', tc('Amanhã'), 'accent'],
    ];
    $done = [1];
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
    // the "…" menu repeated in the widgets' corner
    $more = fn (string $label) => new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
        '<x-kole::dropdown-menu icon="ellipsis" no-arrow :aria-label="$a" appearance="text" severity="secondary" size="small" align="end" :items="$items" />',
        ['a' => $w('options', ['label' => $label]), 'items' => [['id' => 'week', 'label' => $w('week')], ['id' => 'month', 'label' => $w('month')], ['id' => 'year', 'label' => $w('year')]]],
    ));
    $dot = fn (string $color) => new \Illuminate\Support\HtmlString('<i class="demo-widget-dot wb-swatch" '.\Celke\Kole\Css::attr(['--wb-swatch' => $color]).'></i>');
    // simple SVG bar chart (no chart library)
    $bars = [[42, 30], [40, 22], [56, 30], [84, 34], [56, 22], [44, 30], [70, 40]];
    $barLabels = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'];
@endphp
<x-layouts.demo :title="t('pages.widgets.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.widgets.title')" icon="layout-grid" breadcrumb />

        {{-- ---- stats with change ---- --}}
        <x-kole::stat-group class="demo-widget-line-stat">
            <x-kole::stat :label="$w('products')" :value="45280" icon="package" color="var(--primary)" :change="1.31" />
            <x-kole::stat :label="$w('orders')" :value="12088" icon="shopping-cart" color="var(--danger-solid)" :change="-12.05" />
            <x-kole::stat :label="$w('sales')" :value="10500" icon="chart-line" color="var(--info-solid)" :change="1.14" />
            <x-kole::stat :label="$w('revenue')" :value="$brl(69270)" icon="wallet" color="var(--brand)" :change="2.58" />
            <x-kole::stat :label="$w('expenses')" :value="$brl(21520)" icon="credit-card" color="var(--success-solid)" :change="-14.69" good-change="low" />
        </x-kole::stat-group>

        <x-kole::stat-group>
            <x-kole::stat :label="$w('projects')" value="676,90" icon="briefcase" color="var(--info-solid)" :change="105.05" :description="$w('n6MinAgo')" />
            <x-kole::stat :label="$w('pendingProjects')" value="406,90" icon="clock" color="var(--danger-solid)" :change="-95.05" :description="$w('n30MinAgo')" />
            <x-kole::stat :label="$w('newProjects')" value="716,80" icon="folder" color="var(--brand)" :change="6.43" :description="$w('n1HAgo')" />
            <x-kole::stat :label="$w('completedProjects')" value="536,80" icon="circle-check" color="var(--success-solid)" :change="-396.03" :description="$w('n30MinAgo')" />
        </x-kole::stat-group>

        <div class="demo-widget-grid-6">
            @foreach ([[tc('Candidaturas'), 1123, 'users', 'var(--primary)', 1.26, 'high'], [tc('Pré-selecionados'), 7123, 'user-plus', 'var(--danger-solid)', 4.26, 'high'],
                [tc('Contratados'), 8123, 'circle-check', 'var(--success-solid)', 6.26, 'high'], [tc('Recusados'), 8123, 'circle-x', 'var(--danger-solid)', 9.26, 'low'],
                [tc('Localidades'), 5123, 'map-pin', 'var(--brand)', 0.86, 'high'], [tc('Currículos enviados'), 5123, 'file-text', 'var(--info-solid)', 9.68, 'high']] as [$label, $v, $icon, $color, $change, $good])
                <x-kole::stat :label="$label" :value="$v" :icon="$icon" :color="$color" :change="$change" :good-change="$good" />
            @endforeach
        </div>

        {{-- ---- targets ---- --}}
        <div class="demo-widget-grid-4">
            @foreach ([['candidates', 'Total no processo seletivo.', 2460, 2.5, 14, 'primary'], ['recruiters', 'Equipe ativa neste mês.', 7539, 3.1, 55, 'accent'],
                ['views', 'Páginas de vagas abertas.', 13693, 5.4, 24, 'success'], ['subscriptions', 'Planos pagos ativos.', 1116, -3.2, 67, 'info']] as [$id, $desc, $v, $change, $goal, $color])
                <x-kole::card :title="$s($id)" :subtitle="tc($desc)">
                    <x-slot:tools>{{ $more($s($id)) }}</x-slot:tools>
                    <div class="demo-widget-goal">
                        {{-- the title is already in the card header: the stat's label is only for screen readers --}}
                        <x-kole::stat :label="$s($id)" :value="$v" :change="$change" class="demo-widget-no-border demo-widget-no-label" />
                        <x-kole::progress :value="$goal" :color="$color" height="sm" :label="$w('target', ['goal' => $goal])" />
                        <small>{{ $w('target', ['goal' => $goal]) }}</small>
                    </div>
                </x-kole::card>
            @endforeach
        </div>

        {{-- ---- band + highlight ---- --}}
        <div class="demo-widget-band-line">
            <x-kole::card no-body-padding>
                <div class="demo-widget-band">
                    @foreach ([[tc('Produtos'), 45280, 'package', 1.31], [tc('Vendas'), 10500, 'chart-line', -1.14], [tc('Receita'), $brl(69270), 'wallet', 2.58], [tc('Pedidos'), 12088, 'shopping-cart', 12.05]] as [$label, $v, $icon, $change])
                        <div class="demo-widget-band-item">
                            <span class="demo-widget-tile"><x-kole::icon :name="$icon" /></span>
                            <x-kole::stat :label="$label" :value="$v" :change="$change" class="demo-widget-no-border demo-widget-stat-p" />
                        </div>
                    @endforeach
                </div>
            </x-kole::card>
            <x-kole::card color="primary">
                <div class="demo-widget-accent">
                    <span class="demo-widget-tile demo-widget-tile--light"><x-kole::icon name="credit-card" /></span>
                    <div><strong>{{ $brl(21520) }}</strong><span>{{ $w('expenses') }}</span></div>
                    <x-kole::badge color="success" label="↑ 14,69%" />
                </div>
            </x-kole::card>
        </div>

        <div class="demo-widget-two">
            <x-kole::card :title="$s('hrSummary')" :subtitle="$w('comparedPreviousMonth')">
                <div class="demo-widget-mini-grid">
                    @foreach ([[tc('Funcionários'), 256, 'users', -1.05], [tc('Candidatos'), 4026, 'user-plus', 0.4], [tc('Localidades'), 48, 'map-pin', 0.82],
                        [tc('Recrutadores'), 1116, 'briefcase', 0.21], [tc('Assinaturas'), 1468, 'bell', -0.153], [tc('Currículos/proporção'), '34%', 'file-text', 0.165]] as [$label, $v, $icon, $change])
                        <div class="demo-widget-mini">
                            <span class="demo-widget-tile"><x-kole::icon :name="$icon" /></span>
                            <x-kole::stat :label="$label" :value="$v" :change="$change" class="demo-widget-no-border demo-widget-stat-p" />
                        </div>
                    @endforeach
                </div>
            </x-kole::card>
            <div class="demo-stack">
                <x-kole::card color="primary" :title="$s('premiumRecruiters')">
                    <x-slot:tools><x-kole::icon name="chevron-right" /></x-slot:tools>
                    <div class="demo-widget-premium">
                        <strong>9.231</strong>
                        <span><x-kole::icon name="arrow-up" />{{ $w('n23SinceLast') }}</span>
                    </div>
                </x-kole::card>
                <x-kole::card>
                    <div class="demo-widget-crypto">
                        <span class="demo-widget-tile"><x-kole::icon name="wallet" /></span>
                        <div>{{ rich('pages.widgets.texts.bitcoin') }}<span>{{ $brl(58151.02) }}</span></div>
                        <div class="demo-widget-crypto-var">
                            <x-kole::badge color="success" appearance="soft" label="↑ 2,14%" />
                            <span>+{{ $brl(5745.62) }}</span>
                        </div>
                    </div>
                    <div class="demo-widget-crypto-actions">
                        <x-kole::button :label="$w('sell')" severity="secondary" appearance="soft" format="rectangle" block :data-kl-toast="$json(['severity' => 'info', 'title' => $w('sale'), 'detail' => $w('simulation')])" />
                        <x-kole::button :label="$w('buy')" appearance="soft" format="rectangle" block :data-kl-toast="$json(['severity' => 'success', 'title' => $w('purchase'), 'detail' => $w('simulation')])" />
                    </div>
                </x-kole::card>
            </div>
        </div>

        <div class="demo-widget-two">
            <x-kole::card :title="$s('teamPerformance')">
                <div class="demo-widget-team">
                    <div>
                        <x-kole::avatar :name="tc($people[0][0])" :photo="$photo(0)" size="3.5rem" />
                        <strong>{{ tc($people[0][0]) }}</strong>
                        <span>{{ $w('topSeller') }}</span>
                    </div>
                    <div><span class="demo-widget-tile"><x-kole::icon name="shopping-cart" /></span><strong>71.234</strong><span>{{ $w('totalTargets') }}</span></div>
                    <div><span class="demo-widget-tile"><x-kole::icon name="chart-column" /></span><strong>66.450</strong><span>{{ $w('totalSales') }}</span></div>
                </div>
                <x-slot:footer><x-kole::button :label="$w('seeEveryonesPerformance')" icon="arrow-right" icon-position="right" appearance="text" format="rectangle" /></x-slot:footer>
            </x-kole::card>
            <x-kole::card :title="$s('salesCategory')">
                <div class="demo-widget-categories">
                    <div><span>{{ $w('totalSales') }}</span>{{ rich('pages.widgets.texts.n55283120k') }}</div>
                    <x-kole::progress height="xl" show-value="inside" :label="$w('salesCategory')"
                                      :segments="[['value' => 25, 'color' => 'primary', 'label' => $w('electronics')], ['value' => 40, 'color' => 'accent', 'label' => $w('home')]]" />
                    <div class="demo-widget-legend">
                        <span>{{ $dot('var(--primary)') }}{{ $w('electronics2') }}</span>
                        <span>{{ $dot('var(--brand)') }}{{ $w('home2') }}</span>
                    </div>
                </div>
            </x-kole::card>
        </div>

        <x-kole::card :title="$s('topSources')" no-body-padding>
            <x-slot:tools>{{ $more($w('topSources')) }}</x-slot:tools>
            <table class="demo-widget-table">
                <thead><tr><th>{{ $w('browser') }}</th><th>{{ $w('views') }}</th><th>{{ $w('share') }}</th></tr></thead>
                <tbody>
                    @foreach ([['Chrome', 37098, true, 62, 'primary'], ['Safari', 37098, true, 58, 'info'], ['Firefox', 54085, false, 42, 'accent'], ['Opera', 74085, true, 48, 'danger'], ['Edge', 54085, false, 44, 'success']] as [$nav, $v, $up, $pct, $color])
                        <tr>
                            <td><span class="demo-widget-nav"><x-kole::avatar :initials="$nav[0]" size="1.75rem" />{{ $nav }}</span></td>
                            <td>{{ Format::number($v) }} <x-kole::icon :name="$up ? 'arrow-up' : 'arrow-down'" :class="$up ? 'demo-widget-up' : 'demo-widget-down'" /></td>
                            <td class="demo-widget-col-progress"><x-kole::progress :value="$pct" :color="$color" height="sm" :label="$nav.': '.$pct.'%'" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-kole::card>

        <div class="demo-widget-two demo-widget-two--wide">
            <x-kole::card :title="$s('taskList')">
                <x-slot:tools><x-kole::button :label="$w('newTask')" icon="plus" size="small" appearance="soft" format="rectangle" /></x-slot:tools>
                <x-kole::tabs id="wb-widget-tasks" variant="soft" :label="$w('tasks')" :tabs="[['value' => 'ativas', 'label' => $w('active')], ['value' => 'concluidas', 'label' => $w('completed'), 'pendingCount' => count($done)]]" data-wb-tasks
                               :data-one="trans_choice('kole::messages.tabs.pendingCount', 1)" :data-other="trans_choice('kole::messages.tabs.pendingCount', 2)">
                    <x-kole::tab value="ativas">
                        <x-kole::list :label="$w('activeTasks')">
                            @foreach ($tasks as $i => [$text, $time, $when, $color])
                                <x-kole::list-item checkbox="box" :name="'wb-task-'.$i" :value="$i" :checked="in_array($i, $done, true)">
                                    {{ $text }}
                                    <x-slot:end><span>{{ $time }}</span><x-kole::badge :color="$color" appearance="soft" :label="$when" /></x-slot:end>
                                </x-kole::list-item>
                            @endforeach
                        </x-kole::list>
                    </x-kole::tab>
                    <x-kole::tab value="concluidas">
                        <x-kole::list :label="$w('completedTasks')">
                            @foreach ($tasks as $i => [$text])
                                <x-kole::list-item icon="circle-check" :data-wb-done="$i" :hidden="! in_array($i, $done, true)">{{ $text }}</x-kole::list-item>
                            @endforeach
                            <x-kole::list-item data-wb-none :hidden="(bool) $done">{{ $w('noCompletedTasks') }}</x-kole::list-item>
                        </x-kole::list>
                    </x-kole::tab>
                </x-kole::tabs>
            </x-kole::card>
            <x-kole::card :title="$s('recentTransactions')">
                <x-slot:tools>{{ $more($w('recentTransactions')) }}</x-slot:tools>
                <x-kole::list variant="no-border">
                    @foreach ([[tc('Compras'), tc('Cartão'), -256.99, '12/03/2026', 'shopping-cart'], [tc('Bolsa de valores'), tc('Transferência'), 18587, '10/03/2026', 'chart-line'],
                        [tc('Mercado'), tc('Cartão'), -256.99, '23/04/2026', 'package'], [tc('Livros'), tc('Cartão'), -256.99, '18/03/2026', 'file-text'],
                        [tc('Empresa'), tc('Transferência'), 5746, '02/05/2026', 'briefcase']] as [$title, $type, $v, $date, $icon])
                        <x-kole::list-item :title="$title">
                            <x-slot:start><span class="demo-widget-tile"><x-kole::icon :name="$icon" /></span></x-slot:start>
                            {{ $type }}
                            <x-slot:end>
                                <span class="demo-widget-transaction">
                                    <strong class="{{ $v < 0 ? 'demo-widget-down' : 'demo-widget-up' }}">{{ ($v < 0 ? '' : '+').$brl($v) }}</strong>
                                    <span>{{ $date }}</span>
                                </span>
                            </x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
        </div>

        <div class="demo-widget-three">
            <x-kole::card :title="$s('taskStatus')">
                <x-slot:tools>
                    <x-kole::dropdown-menu :label="$w('weekly')" size="small" appearance="soft" format="rectangle" align="end"
                                           :items="[['id' => 'week', 'label' => $w('weekly'), 'active' => true], ['id' => 'month', 'label' => $w('monthly')]]" />
                </x-slot:tools>
                <x-kole::list variant="no-border">
                    @foreach ([[0, 'Novo design do site', 90, 'primary'], [1, 'Novo projeto de anúncios', 65, 'accent'], [2, 'Novo design do site', 45, 'success'], [3, 'Relatório de vendas', 75, 'info'], [4, 'Novo design do site', 55, 'warning']] as [$i, $text, $pct, $color])
                        <x-kole::list-item :title="tc($people[$i][0])">
                            <x-slot:start><x-kole::avatar :name="tc($people[$i][0])" :photo="$photo($i)" size="2rem" /></x-slot:start>
                            <span class="demo-widget-status-line">{{ tc($text) }}<x-kole::progress :value="$pct" :color="$color" height="xs" :label="tc($text).': '.$pct.'%'" /></span>
                            <x-slot:end><span class="demo-widget-status">{{ $pct }}%</span></x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
            <x-kole::card :title="$s('teamMembers')">
                <x-slot:tools><x-kole::button :label="$w('seeAll')" icon="arrow-right" icon-position="right" size="small" appearance="soft" format="rectangle" /></x-slot:tools>
                <x-kole::list variant="no-border">
                    @foreach ($people as $i => [$name, , $city])
                        <x-kole::list-item :title="tc($name)">
                            <x-slot:start><x-kole::avatar :name="tc($name)" :photo="$photo($i)" size="2rem" /></x-slot:start>
                            {{ $w('hiHowYou') }}
                            <x-slot:end>
                                <span class="demo-widget-member">
                                    <x-kole::badge color="success" appearance="soft" icon="map-pin" :label="$city" />
                                    <x-kole::button icon="message-square" :tooltip="$w('message')" :aria-label="$w('message2', ['name' => $name])" size="small" appearance="soft" severity="accent" format="rectangle" />
                                </span>
                            </x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
            <x-kole::card :title="$s('newCandidates')">
                <x-slot:tools><x-kole::badge color="primary" appearance="soft" :label="$w('today')" /></x-slot:tools>
                <x-kole::list variant="no-border">
                    @foreach (['Desenvolvedor full-stack', 'Designer de interface', 'Líder de equipe', 'Gerente de produto', 'Desenvolvedor web'] as $i => $spot)
                        <x-kole::list-item :title="tc($people[$i][0])">
                            <x-slot:start><x-kole::avatar :name="tc($people[$i][0])" :photo="$photo($i)" size="2rem" /></x-slot:start>
                            {{ $w('applied', ['spot' => tc($spot)]) }}
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
        </div>

        <div class="demo-widget-three">
            <x-kole::card :title="$s('quickTransfer')">
                <div class="demo-widget-transfer" data-wb-transfer data-template="{{ $w('send2', ['name' => '{name}']) }}"
                     data-toast="{{ $json(['severity' => 'success', 'title' => $w('transferSent'), 'detail' => $w('to', ['value' => '{value}', 'name' => '{name}'])]) }}">
                    <div class="demo-widget-transfer-people" role="radiogroup" aria-label="{{ $w('send') }}">
                        @foreach ($people as $i => [$name])
                            <button type="button" role="radio" aria-checked="{{ $i === 2 ? 'true' : 'false' }}" aria-label="{{ tc($name) }}" data-name="{{ $name }}" @class(['is-current' => $i === 2])>
                                <x-kole::avatar :name="tc($name)" :photo="$photo($i)" size="2.25rem" />
                            </button>
                        @endforeach
                    </div>
                    <x-kole::text-field name="account" id="wb-transfer-account" :label="$w('send2', ['name' => $people[2][0]])" value="11 96773-1611">
                        <x-slot:suffix><x-kole::button :label="$w('review')" size="small" appearance="text" format="rectangle" /></x-slot:suffix>
                    </x-kole::text-field>
                    <x-kole::currency-field name="amount" :label="$w('amount')" :value="2000" />
                    <x-kole::button :label="$w('transfer')" icon="send" format="rectangle" block data-wb-transfer-send />
                </div>
            </x-kole::card>
            <x-kole::card :title="$s('recentCandidates')" :subtitle="$w('applicationsInterviewsWeek')">
                <svg class="demo-widget-bars" viewBox="0 0 280 168" role="img" aria-label="{{ $w('candidatesDayWeekApplications') }}">
                    @foreach ([0, 25, 50, 75, 100] as $v)
                        <line x1="0" x2="280" y1="{{ 150 - $v / 100 * 150 }}" y2="{{ 150 - $v / 100 * 150 }}" class="demo-widget-grid" />
                    @endforeach
                    @foreach ($bars as $i => [$a, $b])
                        @php $x = $i * 40 + 20; @endphp
                        <g>
                            <rect x="{{ $x - 9 }}" y="{{ 150 - $a * 1.5 }}" width="7" height="{{ $a * 1.5 }}" rx="2" class="demo-widget-bar-a" />
                            <rect x="{{ $x + 2 }}" y="{{ 150 - $b * 1.5 }}" width="7" height="{{ $b * 1.5 }}" rx="2" class="demo-widget-bar-b" />
                            <text x="{{ $x }}" y="164" text-anchor="middle" class="demo-widget-axis">{{ $barLabels[$i] }}</text>
                        </g>
                    @endforeach
                </svg>
                <div class="demo-widget-legend">
                    <span>{{ $dot('var(--primary)') }}{{ $w('applications') }}</span>
                    <span>{{ $dot('var(--border-2)') }}{{ $w('interviews') }}</span>
                </div>
            </x-kole::card>
            <x-kole::card :title="$s('contact')" :subtitle="$w('fillFormOurTeam')">
                <x-kole::list variant="no-border">
                    @foreach ([['phone', tc('Telefone'), '(11) 3123-5678', 'primary'], ['mail', tc('E-mail'), 'contato@exemplo.com', 'danger'], ['clock', tc('Horário'), tc('Seg a sex, 9h às 18h'), 'success'], ['map-pin', tc('Endereço'), 'Av. Paulista, 1000 · São Paulo', 'accent']] as [$icon, $title, $text, $color])
                        <x-kole::list-item :title="$title">
                            <x-slot:start><span class="demo-widget-tile demo-widget-tile--{{ $color }}"><x-kole::icon :name="$icon" /></span></x-slot:start>
                            {{ $text }}
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
        </div>
    </div>
</x-layouts.demo>
