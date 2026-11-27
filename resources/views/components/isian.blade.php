@props(['label', 'name', 'type' => 'text', 'value' => null, 'bantuan' => null])
@php
    $id = 'isian-'.$name;
    $galat = $errors->first($name);
@endphp
<div @class(['isian', 'galat' => $galat])>
    <label for="{{ $id }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @if ($galat) aria-invalid="true" aria-describedby="{{ $id }}-galat" @endif {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @if ($galat) aria-invalid="true" aria-describedby="{{ $id }}-galat" @endif {{ $attributes }}>{{ $slot }}</select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" @if ($type !== 'password' && $type !== 'file') value="{{ old($name, $value) }}" @endif
               @if ($galat) aria-invalid="true" aria-describedby="{{ $id }}-galat" @endif {{ $attributes }}>
    @endif
    @if ($galat)
        <p class="pesan-galat" id="{{ $id }}-galat">{{ $galat }}</p>
    @elseif ($bantuan)
        <p class="bantuan">{{ $bantuan }}</p>
    @endif
</div>
