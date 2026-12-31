@props(['name','label','options'=>[],'value'=>'','placeholder'=>null,'required'=>false])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <select name="{{ $name }}" id="{{ $name }}" @if($required) required @endif>
        @if($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach($options as $key=>$text)<option value="{{ $key }}" @selected((string)old($name,$value)===(string)$key)>{{ $text }}</option>@endforeach
    </select>
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</div>
