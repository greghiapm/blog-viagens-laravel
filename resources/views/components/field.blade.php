@props(['name', 'label', 'hint' => null, 'bag' => 'default', 'id' => null])
@php $id ??= $name; $error = $errors->getBag($bag)->first($name); @endphp
<div {{ $attributes }}>
    <label for="{{ $id }}" class="mb-1.5 block font-bold">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)<p class="mt-1.5 text-sm text-suave">{{ $hint }}</p>@endif
    @if ($error)<p class="mt-1.5 font-semibold text-erro">{{ $error }}</p>@endif
</div>
