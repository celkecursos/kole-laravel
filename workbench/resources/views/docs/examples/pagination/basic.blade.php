@php
    // in the app: $orders = Order::paginate(request('per_page', 20));
    $page = max(1, (int) request('page', 3));
    $perPage = in_array((int) request('per_page'), [10, 20, 50], true) ? (int) request('per_page') : 20;
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(range(1, $perPage), 487, $perPage, $page, ['path' => request()->url()]);
@endphp
<x-kole::pagination :paginator="$paginator" :per-page="[10, 20, 50]" />
