@props([
    'data' => [],
    'title' => null,
    'height' => 250,
    'colors' => ['#651525', '#b34457', '#d78794', '#825244', '#a3755b', '#e7b4a3'],
    'darkColors' => null,
    'textLegend' => false,
    'loading' => false,
])

@php
    $chartId = 'donut-chart-' . ($attributes['id'] ?? uniqid());
    $darkColors ??= ['#f0f0f0', '#8a8a8a', '#bcbcbc', '#606060', '#d5d5d5', '#a5a5a5'];
@endphp

<div class="relative min-w-0 {{ $loading ? 'h-64' : '' }}">
    @if ($loading)
        <x-loading-skeleton class="h-64" />
    @else
        @if ($title)
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
        @endif
        <div @if ($textLegend) style="height: clamp(9rem, 20vw, {{ $height }}px);" aria-hidden="true" @endif>
            <div id="{{ $chartId }}" class="w-full"></div>
        </div>
        @if ($textLegend)
            <ul class="mt-2 grid gap-2 text-sm">
                @foreach ($data as $slice)
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-[var(--donut-swatch)] dark:bg-[var(--donut-swatch-dark)]"
                            style="--donut-swatch: {{ $colors[$loop->index % count($colors)] }}; --donut-swatch-dark: {{ $darkColors[$loop->index % count($darkColors)] }};"
                            aria-hidden="true"></span>
                        <span class="min-w-0 flex-1 break-words">{{ $slice['x'] }}</span>
                        <span class="shrink-0 font-semibold tabular-nums">{{ number_format($slice['y']) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const target = document.getElementById(@js($chartId));
                const textLegend = @js($textLegend);

                window.renderDashboardChart(target, {
                    series: @js(array_column($data, 'y')),
                    labels: @js(array_column($data, 'x')),
                    chart: {
                        type: 'donut',
                        height: textLegend ? '100%' : @js($height),
                        toolbar: { show: false },
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: { show: !textLegend },
                            },
                        },
                    },
                    dataLabels: {
                        enabled: !textLegend,
                        formatter: (value, options) => options.w.globals.series[options.seriesIndex],
                    },
                    legend: { show: !textLegend, position: 'bottom' },
                }, { lightColors: @js($colors), darkColors: @js($darkColors) });
            });
        </script>
        @endpush
    @endif
</div>