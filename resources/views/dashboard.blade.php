<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Campus IT Issue Tracker Dashboard</h2>
            <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded text-sm">Manage Tickets</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Total Tickets</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalTickets ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Open Tickets</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $openTickets ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Resolved Tickets</p>
                <p class="text-3xl font-bold text-green-600">{{ $resolvedTickets ?? 0 }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
