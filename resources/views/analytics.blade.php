{{-- resources/views/shorturls/analytics.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Analytics for: {{ $url->slug }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg w-full overflow-hidden">
            <table class="table-auto w-full divide-y divide-gray-200">
                <thead class="bg-green-500 text-black">
                <tr>
                    <th class="px-6 py-3">IP Address</th>
                    <th class="px-6 py-3">User Agent</th>
                    <th class="px-6 py-3">Referrer</th>
                    <th class="px-6 py-3">Clicked At</th>
                </tr>
                </thead>
                <tbody>
                @forelse($analytics as $click)
                    <tr>
                        <td>{{ $click->ip ?? 'N/A' }}</td>
                        <td>{{ $click->user_agent ?? 'N/A' }}</td>
                        <td>{{ $click->referrer ?? 'N/A' }}</td>
                        <td>{{ $click->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-500">No clicks yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
