@props(['action','message'=>'هل أنت متأكد من الحذف؟','label'=>'حذف'])
<form action="{{ $action }}" method="POST" onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{ $message }}">
    @csrf @method('DELETE')<button class="danger small" type="submit">{{ $label }}</button>
</form>
