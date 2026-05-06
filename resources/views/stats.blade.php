@extends('layouts.app')
 
@section('content')
 
{{-- Header --}}
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('dashboard') }}"
       class="text-gray-400 hover:text-gray-600 text-sm">
        ← Back
    </a>
    <h1 class="text-2xl font-bold text-gray-800">
        Analytics: /{{ $link->short_code }}
    </h1>
</div>
 
{{-- Stats Summary --}}
<div class="grid grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Total Clicks</p>
        <p class="text-3xl font-bold">{{ $link->clicks->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Today</p>
        <p class="text-3xl font-bold text-blue-600">{{ $link->clicksToday() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">This Week</p>
        <p class="text-3xl font-bold text-green-600">{{ $link->clicksThisWeek() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Created</p>
        <p class="text-lg font-bold text-gray-700">
            {{ $link->created_at->diffForHumans() }}
        </p>
    </div>
</div>
 
{{-- Chart --}}
<div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
    <h2 class="font-semibold text-gray-700 mb-4">Clicks per day (last 30 days)</h2>
    <canvas id="clickChart" height="80"></canvas>
</div>
 
{{-- Referers table --}}
@if($referers->count())
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-700">Top Referrers</h2>
    </div>
    <table class="w-full text-sm">
        <tbody class="divide-y divide-gray-100">
            @foreach($referers as $ref)
            <tr>
                <td class="px-6 py-3 text-gray-600 truncate max-w-sm">
                    {{ $ref->referer }}
                </td>
                <td class="px-6 py-3 text-right font-medium">
                    {{ $ref->count }} clicks
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
 
{{-- Chart.js script --}}
<script>
const labels = @json($dailyClicks->pluck('date'));
const data   = @json($dailyClicks->pluck('count'));
 
new Chart(document.getElementById('clickChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Clicks',
            data,
            backgroundColor: 'rgba(37, 99, 235, 0.15)',
            borderColor: 'rgba(37, 99, 235, 0.8)',
            borderWidth: 1.5,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
 
@endsection
 