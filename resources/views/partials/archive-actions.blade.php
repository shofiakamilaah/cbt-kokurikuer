@php
    $queryParams = array_merge(
        request()->only(['semester_id', 'classroom_id', 'date', 'floor_id']),
        ['type' => $type]
    );
    if (!isset($queryParams['date']) && !in_array($type, ['assignments'])) {
        $queryParams['date'] = today()->toDateString();
    }
@endphp
<div class="flex flex-wrap gap-2">
    <a href="{{ route('profile.index', $queryParams) }}"
       class="rounded-lg border border-primary px-3 py-2 text-sm font-semibold text-primary hover:bg-primary/5 transition">
        Arsip hari ini
    </a>
    <a href="{{ route('profile.export', $queryParams) }}"
       class="rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-white shadow hover:bg-forest transition">
        Export Excel
    </a>
</div>
