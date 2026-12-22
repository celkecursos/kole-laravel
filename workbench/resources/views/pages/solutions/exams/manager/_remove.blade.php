{{-- "Apagar" a stage or an exam: confirmation, then POST /manager/remove with the path (s1 · s1/e1) --}}
@php use Workbench\App\Docs\DemoExams as E; @endphp
<form method="POST" action="{{ url(E::url('/manager/remove')) }}" data-kl-confirm="{{ E::x('deleteText') }}"
      data-kl-confirm-title="{{ E::x('deleteTitle', ['name' => $name]) }}" data-kl-confirm-label="{{ E::x('delete') }}" data-kl-confirm-severity="danger">
    @csrf
    <input type="hidden" name="path" value="{{ $path }}">
    <x-kole::button type="submit" :label="E::x('delete')" icon="trash-2" size="small" severity="danger" appearance="soft" />
</form>
