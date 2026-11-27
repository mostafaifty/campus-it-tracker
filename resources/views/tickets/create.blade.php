<x-app-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded mt-6">
        <h2 class="text-xl font-bold mb-4">Submit IT Issue Ticket</h2>
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block font-medium">Title</label>
                <input type="text" name="title" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded p-2" required></textarea>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Submit Ticket</button>
        </form>
    </div>
</x-app-layout>
