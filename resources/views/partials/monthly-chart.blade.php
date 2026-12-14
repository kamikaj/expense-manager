<div class="card chart-card">
    <div class="card-body">
        <h5 class="card-title">{{ $title }}</h5>
        <div class="chart-box">
            <canvas id="{{ $id }}"></canvas>
        </div>
    </div>
</div>

@once
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
@endonce

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById(@json($id));

        function themeColors() {
            const s = getComputedStyle(document.body);
            return {
                text: s.color,
                grid: s.getPropertyValue('--bs-border-color').trim() || 'rgba(128, 128, 128, 0.25)',
                rgb: s.getPropertyValue('--bs-primary-rgb').trim() || '13, 110, 253',
            };
        }

        function applyTheme(chart) {
            const c = themeColors();
            chart.options.scales.x.ticks.color = c.text;
            chart.options.scales.y.ticks.color = c.text;
            chart.options.scales.x.grid.color = c.grid;
            chart.options.scales.y.grid.color = c.grid;
            chart.data.datasets[0].backgroundColor = 'rgba(' + c.rgb + ', 0.6)';
            chart.data.datasets[0].borderColor = 'rgb(' + c.rgb + ')';
            chart.update();
        }

        const chart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: @json(__('Kwota')),
                    data: @json($values),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: {}, grid: {} },
                    y: { beginAtZero: true, ticks: {}, grid: {} }
                }
            }
        });

        applyTheme(chart);

         let queued = false;
        function refreshTheme() {
            if (queued) return;
            queued = true;
            requestAnimationFrame(function () {
                queued = false;
                applyTheme(chart);
            });
        }

        const observer = new MutationObserver(refreshTheme);
        [document.documentElement, document.body].forEach(function (el) {
            observer.observe(el, { attributes: true });
        });

        window.matchMedia('(prefers-color-scheme: dark)')
            .addEventListener('change', refreshTheme);

        window.addEventListener('storage', refreshTheme);
    });
</script>