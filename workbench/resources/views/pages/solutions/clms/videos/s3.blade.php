{{-- kole-react demo/pages/solutions/clms/Videos.tsx (S3Upload): each file's lesson is saved on change;
     the upload runs on the server (DemoClms::s3Sending) and workbench.js follows it ([data-wb-follow]) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $batches = C::batchOptions();
    $batch = C::batch($batches[1]['value']);
    $files = C::s3Files();
    $map = C::s3Map();
    $mapped = count(array_filter($files, fn ($f) => $map[$f['file']] ?? null));
    $sending = C::s3Sending();
    $lessonOptions = array_map(fn ($l) => ['value' => $l['id'], 'label' => $x($l['id'])], C::lessons());
    $mapUrl = url(C::url('/videos/s3/map'));
@endphp
<x-clms.layout :title="$x('s3')">
    <div class="demo-stack" data-wb-follow @if ($sending) data-wb-busy @endif data-wb-done-toast="{{ $x('uploaded') }}" data-wb-done-detail="{{ $x('mapped', ['n' => $mapped, 'total' => count($files)]) }}">
        <x-kole::page-header :title="$x('s3')" icon="cloud-upload" breadcrumb>
            <x-slot:actions>
                <form id="clms-s3-send" method="post" action="{{ url(C::url('/videos/s3/send')) }}" hidden>@csrf</form>
                <x-kole::button type="submit" form="clms-s3-send" :label="$x('sendToS3')" icon="cloud-upload" :loading="$sending > 0" :disabled="! $mapped" />
            </x-slot:actions>
            {{ $x('s3Text') }}
        </x-kole::page-header>
        <form class="clms-toolbar clms-toolbar--start" method="get">
            <x-kole::select-field name="batch" :label="$x('chooseBatch')" :options="$batches" :value="$batch" :placeholder="false" data-kl-submit-on-change />
            <span class="clms-note">{{ $x('mapped', ['n' => $mapped, 'total' => count($files)]) }}</span>
        </form>
        @if ($sending)
            <x-kole::progress :value="$sending" animated show-value="end" :label="$x('sendToS3')" />
        @endif
        <x-kole::table :label="$x('s3')">
            <x-slot:header>
                <th scope="col" {!! Css::attr(['width' => '12rem']) !!}>{{ $x('localFile') }}</th>
                <th scope="col" class="is-right" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('size') }}</th>
                <th scope="col">{{ $x('targetLesson') }}</th>
                <th scope="col" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('statusLabel') }}</th>
            </x-slot:header>
            @foreach ($files as $f)
                <tr>
                    <td class="is-featured">{{ $f['file'] }}</td>
                    <td class="is-right">{{ Format::number(C::mb($f['minutes'])) }} MB</td>
                    <td>
                        <form method="post" action="{{ $mapUrl }}">
                            @csrf
                            <input type="hidden" name="file" value="{{ $f['file'] }}">
                            <x-kole::select-field name="lesson" variant="inline" :aria-label="$x('targetLesson').': '.$f['file']" :placeholder="$x('noLesson')" clear-button
                                                  :options="$lessonOptions" :value="$map[$f['file']] ?? null" :id="'s3-'.$loop->index" data-kl-submit-on-change />
                        </form>
                    </td>
                    <td>
                        @if ($map[$f['file']] ?? null)
                            <x-kole::status :label="$x('ready')" severity="success" />
                        @else
                            <x-kole::status :label="$x('noLesson')" severity="warning" />
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
