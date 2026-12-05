@props([
    'data' => [],
    'title' => null,
    'height' => 250,
    'loading' => false,
])

@php
    $chartId = 'line-chart-' . ($attributes['id'] ?? uniqid());
@endphp

<div class="relative min-w-0 {{ $loading ? 'h-64' : '' }}">
    @if($loading)
        <x-loading-skeleton class="h-64" />
    @else
        <div class="flex items-center justify-between mb-4">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
            @endif
        </div>
        <div id="{{ $chartId }}" style="height: {{ $height }}px;"></div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const options = {
            series: [{
                name: 'Count',
                data: @js($data)
            }],
            chart: {
                type: 'line',
                height: {{ $height }},
                toolbar: { show: false },
                zoom: { enabled: false },
            },
            stroke: {
                curve: 'smooth',
                width: 2,
            },
            xaxis: {
                type: 'category',
                labels: {
                    rotate: -45,
                },
            },
            yaxis: {
                labels: {
                    formatter: function (val) { return val.toFixed(0) }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) { return val }
                }
            },
            grid: {
                strokeDashArray: 4,
            },
            theme: {
                mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
            }
        };

        window.renderDashboardChart(document.getElementById(@js($chartId)), options);
    });
</script>
@endpush
