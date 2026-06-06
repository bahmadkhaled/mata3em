<div class="relative" x-data="{ open: false }" wire:poll.30s="refreshNotifications">
    <button type="button" @click="open = !open" class="relative rounded-lg p-2 hover:bg-gray-100">
        <svg class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if ($unreadCount > 0)
            <span class="absolute end-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
    </button>

    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        x-transition
        class="absolute end-0 z-50 mt-2 w-80 rounded-xl border border-gray-200 bg-white shadow-lg"
    >
        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
            <span class="text-sm font-semibold text-gray-900">Notifications</span>
            @if ($unreadCount > 0)
                <button type="button" wire:click="markAllAsRead" class="text-xs font-medium text-orange-500 hover:text-orange-600">Mark all read</button>
            @endif
        </div>
        <div class="max-h-80 overflow-y-auto">
            @forelse ($notifications as $notification)
                @php $data = $notification->data; @endphp
                <a href="{{ url($data['action_url'] ?? '#') }}"
                   wire:click="markAsRead('{{ $notification->id }}')"
                   @click="open = false"
                   class="block border-b border-gray-50 px-4 py-3 hover:bg-gray-50">
                    <p class="text-sm text-gray-900">{{ $data['message'] ?? '' }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <p class="px-4 py-8 text-center text-sm text-gray-500">No new notifications</p>
            @endforelse
        </div>
    </div>
</div>


