<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 bg-white shadow rounded mt-6">
        <h2 class="text-2xl font-bold">{{ $ticket->title }}</h2>
        <p class="text-sm text-gray-600 mb-2">Status: <strong>{{ $ticket->status }}</strong> | Target SLA: <strong>{{ $sla }}</strong></p>
        <p class="mb-6">{{ $ticket->description }}</p>

        <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="mb-6 flex gap-2">
            @csrf @method('PATCH')
            <select name="status" class="border rounded p-2">
                <option value="Open" @selected($ticket->status === 'Open')>Open</option>
                <option value="In Progress" @selected($ticket->status === 'In Progress')>In Progress</option>
                <option value="Resolved" @selected($ticket->status === 'Resolved')>Resolved</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Update Status</button>
        </form>

        <h3 class="font-bold mb-2">Comments</h3>
        @foreach($ticket->comments as $comment)
            <div class="border-t py-2">
                <p class="text-sm font-semibold">{{ $comment->user->name }}</p>
                <p>{{ $comment->body }}</p>
            </div>
        @endforeach

        <form method="POST" action="{{ route('tickets.comments', $ticket) }}" class="mt-4">
            @csrf
            <textarea name="body" rows="2" class="w-full border rounded p-2 mb-2" placeholder="Add a comment..." required></textarea>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Post Comment</button>
        </form>
    </div>
</x-app-layout>
