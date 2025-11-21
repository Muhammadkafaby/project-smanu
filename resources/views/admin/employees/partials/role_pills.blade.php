{{-- resources/views/admin/employees/partials/role_pills.blade.php --}}
@if (count($activeRoles))
  <div class="flex flex-wrap gap-1">
    @foreach ($activeRoles as $rn)
      <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700">
        {{ __('roles.' . $rn) }}
      </span>
    @endforeach
  </div>
@else
  <span class="text-gray-400">— belum ada —</span>
@endif