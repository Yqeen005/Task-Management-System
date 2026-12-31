@props(['name','label','type'=>'text','value'=>'','required'=>false])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea name="{{ $name }}" id="{{ $name }}" @if($required) required @endif>{{ old($name,$value) }}</textarea>
    @else
        <input name="{{ $name }}" id="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name,$value) }}" @if($required) required @endif>
    @endif
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</div>
