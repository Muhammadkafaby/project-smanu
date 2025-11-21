@props([
  'label' => null,
  'name',
  'id' => null,
  'type' => 'text',
  'value' => null,
  'required' => false,
])

@php
  $theId = $id ?: $name;
@endphp

<div {{ $attributes->class([]) }}>
  @if($label)
    <label for="{{ $theId }}" class="block text-sm text-gray-700">
      {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
    </label>
  @endif

  <input
    id="{{ $theId }}"
    name="{{ $name }}"
    type="{{ $type }}"
    value="{{ old($name, $value) }}"
    @if($required) required @endif
    class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
  />

  @error($name)
    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
  @enderror
</div>
