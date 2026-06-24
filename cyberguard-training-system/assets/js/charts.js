(function () {
    'use strict';

    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { color: '#94A3B8' } } },
        scales: {
            x: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(148,163,184,0.1)' } },
            y: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(148,163,184,0.1)' }, beginAtZero: true }
        }
    };

    window.initAdminCharts = function (data) {
        if (typeof Chart === 'undefined') return;

        const accent = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#22C55E';
        const blue = '#3B82F6';
        const orange = '#F59E0B';
        const purple = '#8B5CF6';

        createChart('userGrowthChart', 'line', data.userGrowth.labels, [{
            label: 'New Users', data: data.userGrowth.values, borderColor: accent, backgroundColor: accent + '33', fill: true, tension: 0.4
        }]);

        createChart('courseCompletionChart', 'doughnut', data.courseCompletion.labels, [{
            data: data.courseCompletion.values,
            backgroundColor: [accent, blue, orange, purple, '#EF4444']
        }], { scales: undefined });

        createChart('quizPerformanceChart', 'bar', data.quizPerformance.labels, [{
            label: 'Average Score %', data: data.quizPerformance.values, backgroundColor: blue
        }]);

        createChart('certificatesChart', 'bar', data.certificates.labels, [{
            label: 'Certificates Issued', data: data.certificates.values, backgroundColor: accent
        }]);

        createChart('cityChart', 'pie', data.cityAnalytics.labels, [{
            data: data.cityAnalytics.values,
            backgroundColor: [accent, blue, orange, purple, '#EF4444', '#06B6D4', '#EC4899']
        }], { scales: undefined });
    };

    function createChart(id, type, labels, datasets, overrides = {}) {
        const canvas = document.getElementById(id);
        if (!canvas) return;
        new Chart(canvas, {
            type,
            data: { labels, datasets },
            options: { ...chartDefaults, ...overrides }
        });
    }
})();
