{{-- kole-react demo/pages/solutions/clms/Email.tsx (Tags) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-clms.layout :title="$x('tags')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('tags')" icon="tag" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('newTag')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('newTag')])" /></x-slot:actions>
            {{ $x('tagsText') }}
        </x-kole::page-header>
        <x-kole::table :label="$x('tags')">
            <x-slot:header>
                <th scope="col">{{ $x('name') }}</th>
                <th scope="col" class="is-right">{{ $x('contacts') }}</th>
                <th scope="col" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('createdAt') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach (C::TAGS as $t)
                <tr>
                    <td class="is-featured"><x-kole::badge appearance="soft" format="pill" color="primary" icon="tag" :label="$x($t['id'])" /></td>
                    <td class="is-right">{{ Format::number($t['contacts']) }}</td>
                    <td>{{ C::date($t['created']) }}</td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="pencil" :label="$x('edit')" severity="primary" :data-kl-toast="$json(['severity' => 'info', 'title' => $x($t['id'])])" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
