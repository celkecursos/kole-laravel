{{--
    kole-react demo/pages/advanced/Assistant.tsx — a template page of an AI assistant inside the system.
    Server side here: the conversations live in the session (Workbench\App\Docs\DemoAssistant), sending is a
    POST with real attachments, and the newest answer shows up block by block (workbench.js), as if it
    arrived by streaming. In a real app the answer comes from the model's API.
--}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoAssistant;

    $a = fn (string $k, array $v = []) => t('pages.assistant.texts.'.$k, $v);
    $chats = DemoAssistant::chats();
    $activeId = request()->has('chat') ? request('chat') : 'c1';
    $chat = collect($chats)->firstWhere('id', $activeId);
    // the newest answer is shown "arriving" only once
    $fresh = $chat ? collect($chat['messages'])->where('fresh', true)->pluck('id')->all() : [];
    if ($fresh) {
        DemoAssistant::save(array_map(fn ($c) => ['messages' => array_map(fn ($m) => array_diff_key($m, ['fresh' => 1]), $c['messages'])] + $c, $chats));
    }
    // sample text with <strong> and <code> (the "rendered Markdown")
    $rich = fn (string $text, bool $raw = false) => new \Illuminate\Support\HtmlString(
        str_replace(['&lt;strong&gt;', '&lt;/strong&gt;', '&lt;code&gt;', '&lt;/code&gt;'], ['<strong>', '</strong>', '<code>', '</code>'], e($raw ? $text : tc($text))));
    $items = array_map(fn ($c) => ['id' => $c['id'], 'title' => tc($c['title']), 'date' => $c['date'], 'pinned' => $c['pinned'] ?? false, 'href' => '/advanced/assistant?chat='.$c['id']], $chats);
    $toolNames = ['docs' => $a('documents'), 'web' => $a('web')];
    $modes = [['id' => 'rapido', 'label' => $a('fast'), 'extra' => $a('shortAnswers')], ['id' => 'detalhado', 'label' => $a('detailed'), 'extra' => $a('thinksLonger')]];
    $title = $chat ? tc($chat['title']) : tc('Nova conversa');
    $history = fn () => new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
        '<x-kole::chat-list :items="$items" :active="$active" new-href="/advanced/assistant?chat=" :action="route(\'demo.assistant.list\')" :confirm-delete="$confirm" />',
        ['items' => $items, 'active' => $chat['id'] ?? null, 'confirm' => $a('chatWillDeleted', ['title' => ':title'])],
    ));
@endphp
<x-layouts.demo :title="t('pages.assistant.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.assistant.title')" icon="sparkles" breadcrumb>{{ $a('templatePageAiAssistant') }}</x-kole::page-header>

        <div class="demo-ai">
            <aside class="demo-ai-side">{{ $history() }}</aside>
            <section class="demo-ai-chat" aria-label="{{ $a('chatAssistant') }}">
                <div class="demo-ai-top">
                    <x-kole::button class="demo-ai-btn-history" icon="panel-left" :aria-label="$a('chatHistory')" :tooltip="$a('history')" severity="secondary" appearance="text" size="small" data-kl-open="wb-ai-history" />
                    <h2 class="demo-ai-title">{{ $title }}</h2>
                    @if ($chat)
                        <x-kole::button icon="square-pen" :aria-label="$a('newChat')" :tooltip="$a('newChat')" severity="secondary" appearance="text" size="small" href="/advanced/assistant?chat=" />
                    @endif
                </div>
                <x-kole::chat :label="$chat ? $title : $a('newChat')" max-width="46rem" data-wb-ai>
                    <x-slot:empty>
                        <x-kole::chat-welcome icon="sparkles" :title="$a('anaHowCanI', ['value' => Format::greeting()])" :description="$a('askAboutSalesOrders')" :suggestions="[
                            ['title' => $a('summarizeMonthsSales'), 'description' => $a('revenueRegionTarget'), 'icon' => 'chart-line'],
                            ['title' => $a('listOverdueOrders'), 'description' => $a('customerDaysOverdue'), 'icon' => 'truck'],
                            ['title' => $a('generateSqlQuerySales'), 'description' => $a('useReport'), 'icon' => 'code'],
                            ['title' => $a('writeCollectionEmail'), 'description' => $a('politeDirect'), 'icon' => 'mail'],
                        ]">
                            <p class="demo-ai-warning">{{ $a('answersMayContainMistakes') }}</p>
                        </x-kole::chat-welcome>
                    </x-slot:empty>
                    @foreach ($chat['messages'] ?? [] as $m)
                        @if ($m['author'] === 'user')
                            <x-kole::message author="user" :name="tc('Você')" :time="\Illuminate\Support\Carbon::parse($m['time'])">
                                {{ tc($m['text']) }}
                                @if (! empty($m['files']) || ! empty($m['tools']))
                                    <x-slot:footer>
                                        <div class="demo-ai-attachments">
                                            @foreach ($m['files'] ?? [] as $f)<x-kole::chip :label="$f['name']" />@endforeach
                                            @foreach ($m['tools'] ?? [] as $tool)<x-kole::chip :field="tc('Com')" :label="$toolNames[$tool] ?? $tool" />@endforeach
                                        </div>
                                    </x-slot:footer>
                                @endif
                            </x-kole::message>
                        @else
                            @php $isFresh = in_array($m['id'], $fresh, true); @endphp
                            <x-kole::message author="assistant" :name="tc('Assistente')" :time="\Illuminate\Support\Carbon::parse($m['time'])" copyable :copy-text="DemoAssistant::textOf($m['answer'])"
                                             :data-wb-fresh="$isFresh ? 'true' : null">
                                <x-slot:avatar><span class="demo-ai-avatar" aria-hidden="true"><x-kole::icon name="sparkles" /></span></x-slot:avatar>
                                @foreach ($m['answer']['blocks'] as $b)
                                    @switch($b['type'])
                                        @case('p')<p>{{ $rich($b['text'], ! empty($b['raw'])) }}</p>@break
                                        @case('title')<h3>{{ tc($b['text']) }}</h3>@break
                                        @case('code')<x-kole::code-block :language="$b['language']" :code="$b['code']" />@break
                                        @case('list')
                                            <{{ ! empty($b['sorted']) ? 'ol' : 'ul' }}>
                                                @foreach ($b['items'] as $it)<li>{{ $rich($it) }}</li>@endforeach
                                            </{{ ! empty($b['sorted']) ? 'ol' : 'ul' }}>
                                            @break
                                        @default
                                            <table>
                                                <thead><tr>@foreach ($b['columns'] as $n => $col)<th @class(['is-num' => in_array($n, $b['numeric'] ?? [], true)])>{{ tc($col) }}</th>@endforeach</tr></thead>
                                                <tbody>
                                                    @foreach ($b['rows'] as $row)
                                                        <tr>@foreach ($row as $n => $cell)<td @class(['is-num' => in_array($n, $b['numeric'] ?? [], true)])>{{ tc($cell) }}</td>@endforeach</tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                    @endswitch
                                @endforeach
                                @if (! empty($m['answer']['references']))
                                    <x-slot:footer>
                                        <x-kole::sources :items="array_map(fn ($r) => ['title' => tc($r['title']), 'detail' => tc($r['detail']), 'excerpt' => isset($r['excerpt']) ? tc($r['excerpt']) : null] + $r, DemoAssistant::SALES_SOURCES)" />
                                    </x-slot:footer>
                                @endif
                                <x-slot:actions>
                                    @foreach ([['regenerate', 'refresh-cw', $a('regenerate')], ['good', 'thumbs-up', $a('goodAnswer')], ['bad', 'thumbs-down', $a('badAnswer')]] as [$do, $icon, $label])
                                        <form method="POST" action="{{ route('demo.assistant.message') }}" class="kl-form-inline">
                                            @csrf
                                            <input type="hidden" name="chat" value="{{ $chat['id'] }}"><input type="hidden" name="message" value="{{ $m['id'] }}"><input type="hidden" name="do" value="{{ $do }}">
                                            <x-kole::button type="submit" :icon="$icon" :aria-label="$label" :tooltip="$label" severity="secondary" appearance="text" size="small"
                                                            :pressed="$do !== 'regenerate' ? ($m['rating'] ?? null) === $do : null" />
                                        </form>
                                    @endforeach
                                </x-slot:actions>
                            </x-kole::message>
                        @endif
                    @endforeach
                    <x-slot:field>
                        <x-kole::message-input :action="route('demo.assistant.send')" name="message" files="files" :placeholder="$a('askAssistant')" data-wb-ai-input>
                            <x-slot:extraActions>
                                <input type="hidden" name="chat" value="{{ $chat['id'] ?? '' }}">
                                <input type="hidden" name="mode" value="rapido" data-wb-ai-mode-value>
                                <span hidden data-wb-ai-tool-inputs data-names="{{ json_encode($toolNames, JSON_UNESCAPED_UNICODE) }}"></span>
                                <x-kole::dropdown-menu icon="plus" :aria-label="$a('add')" :tooltip="$a('attachTools')" severity="secondary" appearance="text" size="small" no-arrow direction="top" data-wb-ai-tools :items="[
                                    ['id' => 'anexar', 'label' => $a('attachFile'), 'icon' => 'paperclip'],
                                    ['type' => 'divider'],
                                    ['type' => 'title', 'label' => $a('tools')],
                                    ['id' => 'docs', 'label' => $a('searchDocuments'), 'icon' => 'file-search'],
                                    ['id' => 'web', 'label' => $a('searchWeb'), 'icon' => 'globe'],
                                ]" />
                                <span class="wb-contents" data-wb-ai-chips></span>
                                <x-kole::dropdown-menu :label="$modes[0]['label']" icon="sparkles" :aria-label="$a('mode', ['label' => $modes[0]['label']])" severity="secondary" appearance="text" size="small" direction="top" data-wb-ai-mode
                                                       :items="array_map(fn ($m, $i) => $m + ['active' => $i === 0], $modes, array_keys($modes))" />
                                {{-- a chip of a chosen tool (copied by the page's script) --}}
                                <template data-wb-ai-chip><x-kole::chip label="" /></template>
                            </x-slot:extraActions>
                        </x-kole::message-input>
                    </x-slot:field>
                </x-kole::chat>
            </section>
        </div>

        <div class="demo-columns">
            <x-kole::card :title="t('pages.assistant.sections.koleComponents')" :subtitle="$a('whatPageUses')">
                <ul class="demo-ai-list">
                    <li>{{ rich('pages.assistant.texts.chatlistHistoryGroupedDate') }}</li>
                    <li>{{ rich('pages.assistant.texts.chatChatwelcomeScrollingFollows') }}</li>
                    <li>{{ rich('pages.assistant.texts.messageinputAttachmentsChipsDrag') }}</li>
                    <li>{{ rich('pages.assistant.texts.messageRichContentTable') }}</li>
                </ul>
            </x-kole::card>
            <x-kole::card :title="t('pages.assistant.sections.whatStaysApp')" :subtitle="$a('outsideLibrary')">
                <ul class="demo-ai-list">
                    <li>{{ rich('pages.assistant.texts.callModelsApiRead') }}</li>
                    <li>{{ rich('pages.assistant.texts.saveFetchHistoryChatlist') }}</li>
                    <li>{{ rich('pages.assistant.texts.uploadAttachmentsReportProgress') }}</li>
                    <li>{{ rich('pages.assistant.texts.renderAnswersMarkdownE') }}</li>
                    <li>{{ $a('storeRatingsChatsAutomatic') }}</li>
                </ul>
            </x-kole::card>
        </div>
    </div>

    <x-kole::dialog id="wb-ai-history" :title="$a('chats')" icon="history" appearance="side" size="small">
        <div class="demo-ai-drawer">{{ $history() }}</div>
    </x-kole::dialog>
</x-layouts.demo>
