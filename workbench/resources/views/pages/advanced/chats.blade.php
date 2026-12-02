{{--
    kole-react demo/pages/advanced/Chats.tsx. The conversation is simulated in the page (workbench.js,
    no network): the answer arrives in chunks through Kole.chat.add/update, Stop interrupts it and the
    "error" chat fails the first answer to show "Try again".
--}}
@php
    $c = fn (string $k) => t('pages.chats.texts.'.$k);
    $s = fn (string $k) => t('pages.chats.sections.'.$k);
    $sources = [
        ['id' => 'f1', 'title' => tc('Política comercial 2026.pdf'), 'detail' => tc('Página 3'),
            'excerpt' => tc('Pedidos acima de R$ 500,00 têm frete grátis para as regiões Sul e Sudeste. Nas demais regiões, o frete é calculado pela tabela da transportadora parceira e aparece no carrinho antes da confirmação do pagamento. Pedidos com itens sob encomenda seguem o prazo do fornecedor.')],
        ['id' => 'f2', 'title' => tc('Tabela de fretes'), 'detail' => tc('Aba "Regiões"'), 'excerpt' => tc('Norte e Nordeste: R$ 39,90 até 10 kg.')],
        ['id' => 'f3', 'title' => tc('Central de ajuda'), 'detail' => tc('Artigo'), 'href' => 'https://example.com/ajuda/frete'],
    ];
    $answers = [
        ['text' => tc("Pedidos acima de R$ 500,00 têm frete grátis no Sul e no Sudeste.\n\nNas outras regiões o frete segue a tabela da transportadora e aparece no carrinho antes do pagamento."), 'sources' => true],
        ['text' => tc("Claro! Os passos são:\n1. Abra o pedido em Pedidos.\n2. Clique em \"Editar\".\n3. Troque o endereço de entrega e salve.\n\nSe o pedido já foi faturado, o endereço não pode mais ser alterado.")],
        ['text' => tc('Links longos também quebram dentro da bolha: https://example.com/um/endereco/bem/comprido/que/nao/cabe/numa/linha/so?parametro=valor-extenso-para-testar-a-quebra')],
    ];
    $sim = json_encode([
        'answers' => $answers, 'you' => tc('Você'), 'assistant' => tc('Assistente'),
        'failText' => tc('A resposta não chegou. Verifique a conexão e tente de novo.'), 'stopped' => tc('Resposta interrompida'),
    ], JSON_UNESCAPED_UNICODE);
    $ago = fn (int $m) => now()->subMinutes($m);
    // the chat's field: the same in the three conversations
    $field = fn () => new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
        '<x-kole::message-input :max-chars="500"><x-slot:extraActions><x-kole::button icon="paperclip" :aria-label="$a" :tooltip="$a" severity="secondary" appearance="text" size="small" /></x-slot:extraActions></x-kole::message-input>',
        ['a' => $c('attachFile')],
    ));
@endphp
<x-layouts.demo :title="t('pages.chats.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.chats.title')" icon="message-square" breadcrumb />

        <x-block :title="$s('chatFillingPage')" :description="$c('sendMessageReplyArrives')">
            <div class="demo-chat-page">
                <x-kole::chat max-width="48rem" data-wb-sim="{{ $sim }}">
                    <x-kole::message author="system">{{ $c('chatStartedToday') }}</x-kole::message>
                    <x-kole::message author="user" :name="tc('Você')" :time="$ago(11)">{{ $c('howDoesFreeShipping') }}</x-kole::message>
                    <x-kole::message author="assistant" :name="tc('Assistente')" avatar :time="$ago(11)" copyable>{{ $answers[0]['text'] }}<x-slot:footer><x-kole::sources :items="$sources" /></x-slot:footer></x-kole::message>
                    <x-kole::message author="user" :name="tc('Você')" :time="$ago(10)">{{ $c('changeOrdersAddress') }}</x-kole::message>
                    <x-kole::message author="assistant" :name="tc('Assistente')" avatar :time="$ago(10)" copyable>{{ $answers[1]['text'] }}</x-kole::message>
                    <x-slot:field>{{ $field() }}</x-slot:field>
                </x-kole::chat>
            </div>
        </x-block>

        <div class="demo-columns">
            <x-kole::card :title="$s('errorRetry')" :subtitle="$c('firstReplyFails')" no-body-padding>
                <div class="demo-chat-card">
                    <x-kole::chat data-wb-sim="{{ $sim }}" data-wb-fail>
                        <x-slot:empty><x-kole::empty-state :title="$c('askQuestion')" :description="$c('firstReplyWillFail')" icon="message-square" /></x-slot:empty>
                        <x-slot:field>{{ $field() }}</x-slot:field>
                    </x-kole::chat>
                </div>
            </x-kole::card>
            <x-kole::card :title="$s('emptyState')" :subtitle="$c('cardFixedHeight')" no-body-padding>
                <div class="demo-chat-card">
                    <x-kole::chat data-wb-sim="{{ $sim }}">
                        <x-slot:field>{{ $field() }}</x-slot:field>
                    </x-kole::chat>
                </div>
            </x-kole::card>
        </div>

        <x-block :title="$s('standaloneMessages')" :description="$c('allStatesWithoutScrolling')">
            <x-kole::message author="user" :name="tc('Você')" :time="now()" state="sending">{{ $c('messageStillBeingSent') }}</x-kole::message>
            <x-kole::message author="assistant" :name="tc('Assistente')" avatar state="generating" />
            <x-kole::message author="assistant" :name="tc('Assistente')" avatar state="generating">{{ $c('partialTextCursorEnd') }}</x-kole::message>
            <x-kole::message author="assistant" :name="tc('Assistente')" avatar state="error" :error="$c('serviceTookTooLong')" retry>{{ $c('beginningReplyStoppedHalfway') }}</x-kole::message>
            <x-kole::message author="assistant" :name="tc('Assistente')" avatar copyable>{{ $c('replyFinishedSourcesOpen') }}<x-slot:footer><x-kole::sources :items="$sources" default-open /></x-slot:footer></x-kole::message>
            <x-kole::message author="system">{{ $c('anaPereiraJoinedChat') }}</x-kole::message>
        </x-block>
    </div>

    {{-- the sources box the simulated answer brings (cloned by the page's script) --}}
    <template data-wb-sources><x-kole::sources :items="$sources" /></template>
</x-layouts.demo>
