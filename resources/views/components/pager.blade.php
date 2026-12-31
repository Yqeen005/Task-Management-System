@props(['items'])
@if($items->hasPages())
<nav class="pagination" aria-label="الصفحات">
    @if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">السابق</a>@else<span class="disabled">السابق</span>@endif
    <span class="current">صفحة {{ $items->currentPage() }} من {{ $items->lastPage() }}</span>
    @if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">التالي</a>@else<span class="disabled">التالي</span>@endif
</nav>
@endif
