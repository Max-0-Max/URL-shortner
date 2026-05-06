extends('layouts.app')
 
@section('content')
 
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">My Links</h1>
    <a href="/" class="bg-blue-600 text-white px-4 py-2 rounded-xl
                       text-sm hover:bg-blue-700">
        + New Link
    </a>
</div>
 
{{-- Summary Cards --}}
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500 mb-1">Total Links</p>
        <p class="text-3xl font-bold text-gray-800">{{ $totalLinks }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500 mb-1">Active Links</p>
        <p class="text-3xl font-bold text-green-600">{{ $activeLinks }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500 mb-1">Total Clicks</p>
        <p class="text-3xl font-bold text-blue-600">{{ $totalClicks }}</p>
    </div>
</div>
 
{{-- Links Table --}}
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-gray-600">Short Link</th>
                <th class="text-left px-4 py-3 text-gray-600">Original URL</th>
                <th class="text-center px-4 py-3 text-gray-600">Clicks</th>
                <th class="text-center px-4 py-3 text-gray-600">Status</th>
                <th class="text-right px-4 py-3 text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($links as $link)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <a href="{{ $link->short_url }}" target="_blank"
                       class="text-blue-600 font-mono hover:underline">
                        /{{ $link->short_code }}
                    </a>
                    @if($link->title)
                        <p class="text-xs text-gray-400">{{ $link->title }}</p>
                    @endif
                </td>
                <td class="px-4 py-3 max-w-xs">
                    <p class="truncate text-gray-600">{{ $link->original_url }}</p>
                </td>
                <td class="px-4 py-3 text-center font-medium text-gray-700">
                    {{ $link->clicks_count }}
                </td>
                <td class="px-4 py-3 text-center">
                    @if($link->isExpired())
                        <span class="bg-red-100 text-red-700 text-xs px-2 py-1
                                     rounded-full">Expired</span>
                    @elseif(!$link->is_active)
                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1
                                     rounded-full">Inactive</span>
                    @else
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1
                                     rounded-full">Active</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('links.stats', $link) }}"
                           class="text-xs text-blue-600 hover:underline">Stats</a>
                        <a href="{{ route('links.qr', $link) }}" target="_blank"
                           class="text-xs text-gray-500 hover:underline">QR</a>
                        <form method="POST"
                              action="{{ route('links.destroy', $link) }}"
                              onsubmit="return confirm('Delete this link?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 hover:underline">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-10 text-center text-gray-400">
                    No links yet.
                    <a href="/" class="text-blue-600 hover:underline">Create one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">
        {{ $links->links() }}
    </div>
</div>
 
@endsection