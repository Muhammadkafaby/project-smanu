@props([
    'openDefault' => false, // bool: state awal
    'persistKey' => null,   // string|null: kalau diisi dan Alpine Persist aktif, state akan disimpan
])

@php
  $dataExpr = $persistKey
      ? " { open: \$persist(" . ($openDefault ? 'true' : 'false') . ").as('".e($persistKey)."') } "
      : " { open: ".($openDefault ? 'true' : 'false')." } ";
@endphp

<div x-data='{!! $dataExpr !!}' class="w-full">
    <button
        @click="open = !open"
        type="button"
        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none"
        :aria-expanded="open.toString()"
        aria-controls="dd-{{ $attributes->get('id') ?? Str::uuid() }}"
    >
        {{ $trigger }}
        <svg class="ml-auto h-4 w-4 shrink-0 transition-transform duration-200"
             :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-collapse.duration.150ms
        x-cloak
        class="mt-1 space-y-1 rounded-lg pl-8"
    >
        {{ $content }}
    </div>
</div>
