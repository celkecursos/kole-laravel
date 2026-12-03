{{-- kole-react demo/pages/solutions/clms/Student.tsx (NewQuestion) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
@endphp
<x-clms.layout :title="$x('newQuestion')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('newQuestion')" icon="plus" breadcrumb />
        <div class="clms-lessons-layout">
            <x-kole::card>
                <form class="clms-form" method="POST" action="{{ url(C::url('/student/ask')) }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="from" value="forum">
                    <x-kole::text-field name="title" :label="$x('questionTitle')" required bag="ask" />
                    <x-kole::select-field name="lesson" :label="$x('whichLesson')" clear-button with-search
                                          :options="array_map(fn ($id) => ['value' => $id, 'label' => $x($id)], C::lessonIds())" />
                    <x-kole::textarea-field name="text" :label="$x('question')" required rows="6" bag="ask" />
                    <x-kole::attachment-field name="attachments" :label="$x('attachFile')" accept="image/*,.pdf,.zip" :max-size="5 * 1024 * 1024" />
                    <div class="clms-form-actions">
                        <x-kole::button :label="$x('cancel')" severity="secondary" appearance="outline" :href="C::url('/student/forum')" />
                        <x-kole::button type="submit" :label="$x('sendQuestion')" icon="send" />
                    </div>
                </form>
            </x-kole::card>
            <x-kole::card :title="$x('goodQuestion')" class="clms-side">
                <ul class="clms-checklist">
                    @foreach (['tip1', 'tip2', 'tip3'] as $k)
                        <li><x-kole::icon name="check" />{{ $x($k) }}</li>
                    @endforeach
                </ul>
            </x-kole::card>
        </div>
    </div>
</x-clms.layout>
