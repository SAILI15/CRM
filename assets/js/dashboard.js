/* dashboard.js
   FIX: Chart.js was inline in index.php — moved here.
   FIX: Reads from window.dashboardData set by PHP.
   FIX: Null checks — no crash if canvas missing.
*/

document.addEventListener('DOMContentLoaded', function () {

    const data = window.dashboardData;
    if (!data) return;

    /* ── LEADS CHART ── */
    const leadsEl = document.getElementById('leadsChart');
    if (leadsEl) {
        new Chart(leadsEl, {
            type: 'line',
            data: {
                labels: data.months,
                datasets: [{
                    label: 'Leads',
                    data: data.leadsData,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.12)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#2563eb'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    /* ── REVENUE CHART ── */
    const revEl = document.getElementById('revenueChart');
    if (revEl) {
        new Chart(revEl, {
            type: 'bar',
            data: {
                labels: data.revMonths,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: data.revData,
                    backgroundColor: '#16a34a',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            callback: val => '₹' + val.toLocaleString('en-IN')
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

});