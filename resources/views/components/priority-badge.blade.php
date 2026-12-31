@props(['priority'])
<span class="badge {{ $priority }}">{{ \App\Support\TaskValues::PRIORITIES[$priority] ?? $priority }}</span>
