<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Submit IT Incident Report
                </h2>
                <p class="text-sm text-gray-500 mt-1">Report hardware faults, network connectivity outages, or lab workstation software bugs.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="px-4 py-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 font-medium rounded-lg text-sm transition">
                &larr; Back to Tickets
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <form method="POST" action="{{ route('tickets.store') }}" class="space-y-6">
                    @csrf

                    <!-- Title -->
                    <div>
                        <label for="title" class="block font-semibold text-sm text-gray-800 mb-1">
                            Issue Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Lab 302 Switch Link Down / Projector HDMI Unresponsive" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror" required>
                        @error('title')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category & Priority Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Category -->
                        <div>
                            <label for="category" class="block font-semibold text-sm text-gray-800 mb-1">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select id="category" name="category" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 @error('category') border-red-500 @enderror" required>
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select incident category...</option>
                                @foreach(['Network & Wi-Fi', 'Lab Hardware', 'Software & OS', 'Projector & AV', 'Account & Email'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="block font-semibold text-sm text-gray-800 mb-1">
                                Urgency Priority <span class="text-red-500">*</span>
                            </label>
                            <select id="priority" name="priority" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 @error('priority') border-red-500 @enderror" required>
                                <option value="Low" @selected(old('priority') === 'Low')>Low (Normal classroom/office request)</option>
                                <option value="Medium" @selected(old('priority', 'Medium') === 'Medium')>Medium (Standard lab workstation issue)</option>
                                <option value="High" @selected(old('priority') === 'High')>High (Multi-user lab or network slowdown)</option>
                                <option value="Critical" @selected(old('priority') === 'Critical')>Critical (Full lab outage / exam stoppage)</option>
                            </select>
                            @error('priority')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Campus Location -->
                    <div>
                        <label for="location" class="block font-semibold text-sm text-gray-800 mb-1">
                            Campus Location <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="e.g. CSE Building - Lab 302, Row B" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 @error('location') border-red-500 @enderror" required>
                        @error('location')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Specify building, room or lab number, and specific workstation / device number if applicable.</p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block font-semibold text-sm text-gray-800 mb-1">
                            Issue Description & Symptoms <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="5" placeholder="Detail error codes, LED light status, affected user count, and steps taken so far..." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror" required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('tickets.index') }}" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-900 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-sm shadow-md shadow-indigo-600/20 transition">
                            Submit Incident Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
