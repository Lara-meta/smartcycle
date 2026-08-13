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

    const mapElement = document.getElementById('hubPerformanceMap');

    if (mapElement && hubData.length > 0) {
        const map = L.map('hubPerformanceMap').setView([3.0190, 101.5872], 16);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const markerBounds = [];

        hubData.forEach(function (hub) {
            const latitude = Number(hub.Latitude);
            const longitude = Number(hub.Longitude);
            const verifiedWeight = Number(hub.VerifiedWeight);
            const capacity = Number(hub.Capacity);

            if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                return;
            }

            let performancePercent = 0;
            if (capacity > 0) {
                performancePercent = Math.min((verifiedWeight / capacity) * 100, 100);
            }

            let markerColor = '#f44336';
            if (performancePercent >= 50) {
                markerColor = '#2e7d32';
            } else if (performancePercent >= 25) {
                markerColor = '#f9a825';
            }

            const marker = L.circleMarker([latitude, longitude], {
                radius: 10 + Math.min(verifiedWeight / 5, 12),
                color: markerColor,
                fillColor: markerColor,
                fillOpacity: 0.75,
                weight: 2
            }).addTo(map);

            marker.bindPopup(`
                <div class="sc-hub-popup">
                    <h3>${escapeHtml(hub.HubName)}</h3>
                    <p><strong>Location:</strong> ${escapeHtml(hub.Location)}</p>
                    <p><strong>Status:</strong> ${escapeHtml(hub.Status)}</p>
                    <p><strong>Verified weight:</strong> ${verifiedWeight.toFixed(1)} kg</p>
                    <p><strong>Verified activities:</strong> ${Number(hub.VerifiedActivities)}</p>
                    <p><strong>Capacity performance:</strong> ${performancePercent.toFixed(1)}%</p>
                </div>
            `);

            markerBounds.push([latitude, longitude]);
        });

        if (markerBounds.length > 0) {
            map.fitBounds(markerBounds, { padding: [30, 30], maxZoom: 17 });
        }

        requestAnimationFrame(function () {
            map.invalidateSize({ pan: false });
        });

        let resizeTimer;

        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                map.invalidateSize({ pan: false });
            }, 150);
        });
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value ?? '';
        return element.innerHTML;
    }

});
