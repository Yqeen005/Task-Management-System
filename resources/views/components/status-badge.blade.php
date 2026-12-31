@props(['status'])
<span class="badge {{ $status }}">{{ \App\Support\TaskValues::STATUSES[$status] ?? $status }}</span>
