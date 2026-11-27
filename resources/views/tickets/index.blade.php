<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Campus IT Tickets</h2>
            <a href="{{ route('tickets.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">+ New Ticket</a>
        </div>
        <div class="bg-white shadow rounded p-4">
            @forelse($tickets as $ticket)
                <div class="border-b py-3 flex justify-between items-center">
                    <div>
                        <a href="{{ route('tickets.show', $ticket) }}" class="font-semibold text-blue-600">{{ $ticket->title }}</a>
                        <p class="text-sm text-gray-500">By {{ $ticket->user->name }} ({{ $ticket->user->role }})</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded bg-gray-200">{{ $ticket->status }}</span>
                </div>
            @empty
                <p class="text-gray-500">No tickets submitted yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
