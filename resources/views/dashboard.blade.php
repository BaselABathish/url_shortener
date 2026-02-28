<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">
        {{-- Success / Error Messages --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form to create short URL --}}
        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
            <form method="POST" action="/shorten" class="flex flex-col sm:flex-row gap-4">
                @csrf
                <input type="text" name="url" placeholder="Original full URL" class="flex-1 px-4 py-2 border rounded">
                <input type="text" name="slug" placeholder="Slug" class="flex-1 px-4 py-2 border rounded">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
                    Create Short URL
                </button>
            </form>
        </div>

        {{-- Table of user's URLs --}}
        <div class="bg-white shadow-sm rounded-lg w-full overflow-hidden">
            <table class="table-auto w-full border-collapse divide-y divide-gray-200" style="table-layout: fixed;">
                <thead class="bg-green-500 text-black">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Original URL</th>
                    <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Shortened URL</th>
                    <th class="px-6 py-3 text-center text-sm font-medium uppercase tracking-wider">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @foreach($my_urls as $url)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900 break-words" style="word-break: break-word; overflow-wrap: break-word;">
                            {{ $url->original_url }}
                        </td>
                        <td class="px-6 py-4 text-sm text-blue-600 hover:underline break-words" style="word-break: break-word; overflow-wrap: break-word;">
                            <a href="/{{ $url->slug }}">{{ url('/') }}/{{ $url->slug }}</a>
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-2">
                            {{-- View Analytics Button --}}
                            <a href="{{ route('analytics', $url->slug) }}"
                               class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition"
                               title="View Analytics">
                                📊
                            </a>

                            {{-- Delete Button --}}
                            <form method="POST" action="/shorten" onsubmit="return confirm('Delete this URL?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $url->id }}">
                                <button class="text-red-500 hover:text-red-700 transition" title="Delete">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
    </div>
    </div>
</x-app-layout>
