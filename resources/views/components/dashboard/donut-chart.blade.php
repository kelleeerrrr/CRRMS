@props([
    'data' => [],
    'title' => null,
    'height' => 250,
    'colors' => ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'],
    'darkColors' => null,
    'textLegend' => false,
    'loading' => false,
])

@php
    $chartId = 'donut-chart-' . ($attributes['id'] ?? uniqid());
    $darkColors ??= $colors;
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
                const root = document.documentElement;
                const target = document.getElementById(@js($chartId));
                if (!target) return;

                const lightColors = @js($colors);
                const darkColors = @js($darkColors);
                const textLegend = @js($textLegend);
                const currentTheme = () => root.classList.contains('dark') ? 'dark' : 'light';
                const themeOptions = mode => ({
                    chart: { background: 'transparent', foreColor: mode === 'dark' ? '#f5f5f5' : '#262626' },
                    theme: { mode },
                    colors: mode === 'dark' ? darkColors : lightColors,
                    stroke: { colors: [mode === 'dark' ? '#1b1b1b' : '#fffdfa'] },
                    tooltip: { theme: mode },
                });

                let mode = currentTheme();
                const appearance = themeOptions(mode);
                const chart = new ApexCharts(target, {
                    ...appearance,
                    series: @js(array_column($data, 'y')),
                    labels: @js(array_column($data, 'x')),
                    chart: {
                        ...appearance.chart,
                        type: 'donut',
                        width: '100%',
                        height: textLegend ? '100%' : @js($height),
                        redrawOnParentResize: true,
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
                });

                chart.render().then(() => {
                    const syncTheme = () => {
                        const nextMode = currentTheme();
                        if (nextMode === mode) return;
                        mode = nextMode;
                        chart.updateOptions(themeOptions(mode), false, false);
                    };

                    new MutationObserver(syncTheme).observe(root, {
                        attributes: true,
                        attributeFilter: ['class'],
                    });
                    syncTheme();
                });
            });
        </script>
        @endpush
    @endif
</div>