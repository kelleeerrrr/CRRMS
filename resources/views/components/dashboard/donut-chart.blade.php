@props([
    'data' => [],
    'title' => null,
    'height' => 250,
    'colors' => ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'],
    'textLegend' => false,
    'loading' => false,
])

@php
    $chartId = 'donut-chart-' . ($attributes['id'] ?? uniqid());
@endphp

<div class="relative {{ $loading ? 'h-64' : '' }}">
    @if($loading)
        <x-loading-skeleton class="h-64" />
    @else
        <div class="flex items-center justify-between mb-4">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
            @endif
        </div>
        <div id="{{ $chartId }}" style="height: {{ $height }}px;" @if ($textLegend) aria-hidden="true" @endif></div>
        @if ($textLegend)
            <ul class="mt-2 grid gap-2 text-sm">
                @foreach ($data as $slice)
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $colors[$loop->index % count($colors)] }};" aria-hidden="true"></span>
                        <span class="min-w-0 flex-1 break-words">{{ $slice['x'] }}</span>
                        <span class="shrink-0 font-semibold tabular-nums">{{ number_format($slice['y']) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const options = {
            series: @js(array_column($data, 'y')),
            labels: @js(array_column($data, 'x')),
            chart: {
                type: 'donut',
                height: {{ $height }},
                toolbar: { show: false },
            },
            colors: @js($colors),
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: @js(!$textLegend),
                            name: {
                                show: true,
                            },
                            value: {
                                show: true,
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: @js(!$textLegend),
                formatter: function (val, opts) {
                    return opts.w.globals.series[opts.seriesIndex]
                }
            },
            legend: {
                show: @js(!$textLegend),
                position: 'bottom',
            },
            theme: {
                mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
            }
        };

        const chart = new ApexCharts(document.querySelector("#{{ $chartId }}"), options);
        chart.render();
    });
</script>
@endpush
