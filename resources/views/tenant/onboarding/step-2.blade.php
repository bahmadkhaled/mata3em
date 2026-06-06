@extends('layouts.onboarding', ['step' => 2])

@section('content')
<form method="POST" action="{{ route('tenant.onboarding.store', ['step' => 2]) }}" class="space-y-4" x-data="{ sameHours: true }">
    @csrf
    <h2 class="text-lg font-semibold">First branch</h2>
    <div><label class="text-sm font-medium">Branch name (English) *</label><input name="name_en" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></div>
    <div><label class="text-sm font-medium">Phone</label><input name="phone" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></div>
    <div><label class="text-sm font-medium">WhatsApp</label><input name="whatsapp_number" placeholder="e.g. 966501234567" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"><p class="mt-1 text-xs text-gray-500">Country code + number, digits only in links</p></div>
    <div><label class="text-sm font-medium">City / area</label><input name="address_en" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="same_hours" value="1" x-model="sameHours" checked> Same hours every day</label>
    <div x-show="sameHours" class="grid grid-cols-2 gap-3">
        <div><label class="text-xs">Open</label><input type="time" name="open_time" value="09:00" class="mt-1 w-full rounded-lg border px-2 py-1 text-sm"></div>
        <div><label class="text-xs">Close</label><input type="time" name="close_time" value="22:00" class="mt-1 w-full rounded-lg border px-2 py-1 text-sm"></div>
    </div>
    <button type="submit" class="w-full rounded-lg bg-orange-500 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Continue</button>
</form>
@endsection

