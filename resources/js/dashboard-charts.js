import ApexCharts from 'apexcharts';

const lightPalette = ['#651525', '#b34457', '#d78794', '#825244', '#a3755b', '#e7b4a3'];
const darkPalette = ['#f0f0f0', '#8a8a8a', '#bcbcbc', '#606060', '#d5d5d5', '#a5a5a5'];

export function renderDashboardChart(target, options, { lightColors = lightPalette, darkColors = darkPalette } = {}) {
    if (!target) return;

    const root = document.documentElement;
    const currentTheme = () => root.classList.contains('dark') ? 'dark' : 'light';
    const themeOptions = mode => {
        const dark = mode === 'dark';

        return {
            chart: { background: 'transparent', foreColor: dark ? '#f5f5f5' : '#262626' },
            theme: { mode },
            colors: dark ? darkColors : lightColors,
            grid: { borderColor: dark ? '#424242' : '#edddda' },
            tooltip: { theme: mode },
            ...(options.chart.type === 'donut' && {
                stroke: { colors: [dark ? '#1b1b1b' : '#fffdfa'] },
            }),
        };
    };

    let mode = currentTheme();
    const appearance = themeOptions(mode);
    const chart = new ApexCharts(target, {
        ...options,
        ...appearance,
        chart: {
            ...options.chart,
            ...appearance.chart,
            width: '100%',
            redrawOnParentResize: true,
        },
        grid: { ...options.grid, ...appearance.grid },
        tooltip: { ...options.tooltip, ...appearance.tooltip },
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
}