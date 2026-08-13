document.addEventListener('DOMContentLoaded', function () {

    const pieCanvas = document.getElementById('categoryPieChart');
    if (pieCanvas) {
        new Chart(pieCanvas, {
            type: 'pie',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryTotals,
                    backgroundColor: [
                        '#2e7d32',
                        '#66bb6a',
                        '#a5d6a7',
                        '#1b5e20',
                        '#81c784'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    const barCanvas = document.getElementById('trendsBarChart');
    if (barCanvas) {
        new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: trendYears,
                datasets: [{
                    label: 'Total Weight (kg)',
                    data: trendTotals,
                    backgroundColor: '#2e7d32',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

});
