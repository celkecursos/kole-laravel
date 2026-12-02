{{-- kole-react demo/pages/site/Site.tsx (Contact): the form POSTs; Laravel validates and comes back with "Message sent" --}}
@php $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v); @endphp
<x-layouts.site :title="$s('contact')">
    <x-site.page-header :current="$s('contact')" :title="$s('talkUs')" :description="$s('weReplyWithinOne')" />
    <x-kole::site-section spacing="wide" :label="$s('contactForm')">
        <div class="demo-site-list-side">
            <x-kole::card class="demo-site-form">
                @if (session('demo.contact.sent'))
                    <x-kole::empty-state :title="$s('messageSent')" :description="$s('wellGetBackYou')" icon="circle-check">
                        <x-kole::button :label="$s('sendAnother')" severity="secondary" appearance="outline" href="/site/contact" />
                    </x-kole::empty-state>
                @else
                    <form class="demo-site-form-grid" method="POST" action="{{ route('demo.site.contact') }}" novalidate>
                        @csrf
                        <x-kole::text-field name="name" :label="$s('name')" :placeholder="$s('yourName')" />
                        <x-kole::email-field name="email" :label="$s('email')" :placeholder="$s('youEmailCom')" />
                        <x-kole::phone-field name="phone" :label="$s('phone')" />
                        <x-kole::select-field name="subject" :label="$s('subject')" value="orcamento" :placeholder="false"
                                              :options="['orcamento' => $s('quote'), 'suporte' => $s('support2'), 'parcerias' => $s('partnerships'), 'outro' => $s('otherOption')]" />
                        <x-kole::textarea-field name="message" class="demo-site-form-full" :label="$s('message')" :placeholder="$s('howCanWeHelp')" />
                        <div class="demo-site-form-foot">
                            <span>{{ $s('sendingYouAgreePrivacy') }}</span>
                            <x-kole::button type="submit" :label="$s('sendMessage')" size="large" />
                        </div>
                    </form>
                @endif
            </x-kole::card>
            <aside class="demo-site-side" aria-label="{{ $s('otherChannels') }}">
                <x-kole::feature-card format="horizontal" icon="phone" :eyebrow="$s('phoneWhatsapp')" title="(11) 0000-0000" />
                <x-kole::feature-card format="horizontal" icon="mail" :eyebrow="$s('email')" :title="$s('contatoSuamarcaCom')" />
                <x-kole::feature-card format="horizontal" icon="map-pin" :eyebrow="$s('address')" :title="$s('n123ExampleStCity')" />
                <x-site.img :legend="$s('map')" ratio="4 / 3" />
            </aside>
        </div>
    </x-kole::site-section>
</x-layouts.site>
