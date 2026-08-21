

if (typeof dashboardData !== 'undefined') {

    const categoryCanvas = document.getElementById('categoryChart');
    if (categoryCanvas) {
        new Chart(categoryCanvas, {
            type: 'bar',
            data: {
                labels: dashboardData.categoryLabels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: dashboardData.categoryTotals,
                    backgroundColor: '#7dce82'
                }]
            },
            options: {
                responsive: true
            }
        });
    }

    const trendCanvas = document.getElementById('trendChart');
    if (trendCanvas) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: dashboardData.trendLabels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: dashboardData.trendTotals,
                    borderColor: '#1e4d2b',
                    fill: false,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true
            }
        });
    }
}
const togglePasswordBtn = document.getElementById('togglePasswordForm');
const passwordForm = document.getElementById('passwordForm');
if (togglePasswordBtn && passwordForm) {
    togglePasswordBtn.addEventListener('click', function () {
        passwordForm.style.display = passwordForm.style.display === 'none' ? 'flex' : 'none';
    });
}
