
@extends('layouts.app')
 
@section('content')
 
{{-- Hero Section --}}
<div class="text-center mb-10">
    <h1 class="text-4xl font-bold text-gray-800 mb-3">
        Shorten any URL in seconds
    </h1>
    <p class="text-gray-500 text-lg">
        Free, fast, and no sign-up required for basic links.
    </p>
</div>
 
{{-- Shortener Form --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-8">
 
    {{-- Success result --}}
    @if (session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
        <p class="text-sm text-green-700 mb-2 font-medium">
            Your short link is ready:
        </p>
        <div class="flex items-center gap-3">
            <a href="{{ session('short_url') }}"
               target="_blank"
               class="text-blue-600 font-mono text-lg font-bold hover:underline">
                {{ session('short_url') }}
            </a>
            <button onclick="navigator.clipboard.writeText('{{ session('short_url') }}')"
                    class="text-xs bg-blue-600 text-white px-3 py-1 rounded-lg
                           hover:bg-blue-700">
                Copy
            </button>
            <img src="{{ route('links.qr', session('code')) }}"
                 class="w-12 h-12" alt="QR code">
        </div>
    </div>
    @endif
 
    <form method="POST" action="{{ route('links.store') }}">
        @csrf
 
        {{-- URL Input --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Long URL
            </label>
            <input type="url" name="url" required
                   value="{{ old('url') }}"
                   placeholder="https://example.com/very/long/url"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3
                          focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                          @error('url') border-red-400 @enderror">
            @error('url')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
 
        {{-- Optional fields in a 3-column grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Custom alias <span class="text-gray-400">(optional)</span>
                </label>
                <div class="flex items-center border border-gray-300 rounded-xl
                            overflow-hidden">
                    <span class="bg-gray-50 px-3 py-3 text-gray-400 text-sm">
                        {{ config('app.url') }}/
                    </span>
                    <input type="text" name="alias"
                           value="{{ old('alias') }}"
                           placeholder="my-link"
                           class="flex-1 px-3 py-3 text-sm focus:outline-none
                                  @error('alias') bg-red-50 @enderror">
                </div>
                @error('alias')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Title <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       placeholder="My campaign link"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3
                              text-sm focus:ring-2 focus:ring-blue-500">
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Expires at <span class="text-gray-400">(optional)</span>
                </label>
                <input type="datetime-local" name="expires_at"
                       value="{{ old('expires_at') }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3
                              text-sm focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
 
        <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-3 rounded-xl
                       hover:bg-blue-700 transition-colors">
            Shorten URL
        </button>
    </form>
</div>
 
@endsection