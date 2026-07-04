/* ============================================================
   KasirFnB — Dashboard Chart
   File: public/js/dashboard.js
   Depends on: Chart.js (loaded via CDN in blade)
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('trendChart');
    if (!ctx || typeof Chart === 'undefined') return;

    var data = window.chartData || [];

    var labels   = data.map(function (d) { return d.date; });
    var incomes  = data.map(function (d) { return d.income; });
    var expenses = data.map(function (d) { return d.expense; });
    var profits  = data.map(function (d) { return d.profit; });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: incomes,
                    backgroundColor: 'rgba(34, 197, 94, 0.75)',
                    borderColor: '#16a34a',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    borderSkipped: false,
                    order: 2,
                },
                {
                    label: 'Pengeluaran',
                    data: expenses,
                    backgroundColor: 'rgba(239, 68, 68, 0.65)',
                    borderColor: '#dc2626',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    borderSkipped: false,
                    order: 2,
                },
                {
                    label: 'Profit',
                    data: profits,
                    type: 'line',
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#f59e0b',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.35,
                    fill: false,
                    order: 1,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 12,
                        boxHeight: 12,
                        padding: 16,
                        font: {
                            family: '"Plus Jakarta Sans", system-ui, sans-serif',
                            size: 12,
                            weight: '600',
                        },
                        color: '#6b7280',
                    },
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#94a3b8',
                    bodyColor: '#e2e8f0',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function (context) {
                            return ' ' + context.dataset.label + ': ' + formatRupiah(context.parsed.y);
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        font: {
                            family: '"Plus Jakarta Sans", system-ui, sans-serif',
                            size: 11,
                        },
                        color: '#9ca3af',
                    },
                },
                y: {
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false,
                    },
                    border: { display: false, dash: [4, 4] },
                    ticks: {
                        font: {
                            family: '"Plus Jakarta Sans", system-ui, sans-serif',
                            size: 11,
                        },
                        color: '#9ca3af',
                        callback: function (value) {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
                            if (value >= 1000)    return 'Rp ' + (value / 1000).toFixed(0) + 'Rb';
                            return 'Rp ' + value;
                        },
                    },
                },
            },
        },
    });
});
