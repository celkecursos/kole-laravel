{{-- kole-react demo/pages/solutions/clms/Student.tsx (Forum): the search is in the address (?q=) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Text;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $search = mb_strtolower(trim((string) request('q', '')));
    $questions = C::state('questions');
    $rows = array_filter(array_map(null, C::qa($questions), $questions), fn ($r) => $search === '' || str_contains(mb_strtolower($r[0]['title'].' '.$r[0]['text']), $search));
@endphp
<x-clms.layout :title="$x('classForum')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('classForum')" icon="message-square" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('newQuestion')" icon="plus" :href="C::url('/student/forum/new')" /></x-slot:actions>
            {{ $x('batch', ['n' => 4]) }}
        </x-kole::page-header>
        <div class="clms-toolbar">
            <x-kole::search-input :placeholder="$x('searchForum')" />
        </div>
        <x-kole::table :label="$x('classForum')" :empty="! count($rows)" :empty-title="$x('noTopics')" :empty-description="$x('noTopicsText')" empty-icon="message-square">
            <x-slot:header>
                <th>{{ $x('topic') }}</th>
                <th class="is-center" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('answers') }}</th>
                <th {!! Css::attr(['width' => '9rem']) !!}>{{ $x('lastActivity') }}</th>
                <th {!! Css::attr(['width' => '9rem']) !!}>{{ $x('status') }}</th>
            </x-slot:header>
            @foreach ($rows as [$q, $raw])
                <tr data-kl-row data-href="{{ url(C::url('/student/forum/open/'.$q['id'])) }}">
                    <td><span class="clms-topic"><strong>{{ $q['title'] }}</strong><small>{{ $q['author']['name'] }}</small></span></td>
                    <td class="is-center">{{ count($q['answers']) }}</td>
                    <td>{{ Text::relativeTime(now()->subHours($raw['hoursAgo'])) }}</td>
                    <td>
                        @if (count($q['answers']))
                            <x-kole::badge color="success" appearance="soft" format="pill" :label="$x('answered')" />
                        @else
                            <x-kole::badge color="warning" appearance="soft" format="pill" :label="$x('unanswered')" />
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
