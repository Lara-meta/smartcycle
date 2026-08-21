document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('sc-map');
    if (mapElement && typeof L !== 'undefined' && typeof hubData !== 'undefined') {
        const map = L.map(mapElement).setView([3.0190, 101.5872], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        let markers = [];

        function addMarkers(hubs) {
            markers.forEach(function (marker) {
                map.removeLayer(marker);
            });
            markers = [];

            hubs.forEach(function (hub) {
                if (!hub.Latitude || !hub.Longitude) return;

                const marker = L.marker([hub.Latitude, hub.Longitude]);
                marker.bindPopup(
                    '<strong>' + hub.HubName + '</strong><br>' +
                    'Location: ' + hub.Location + '<br>' +
                    'Materials: ' + hub.Materials + '<br>' +
                    'Capacity: ' + hub.Capacity + ' kg<br>' +
                    'Status: ' + hub.Status
                );
                marker.addTo(map);
                markers.push(marker);
            });
        }

        addMarkers(hubData);

        const materialFilter = document.getElementById('material-filter');
        if (materialFilter) {
            materialFilter.addEventListener('change', function () {
                const selectedMaterial = this.value;
                const filteredHubs = selectedMaterial === ''
                    ? hubData
                    : hubData.filter(function (hub) {
                        return hub.Materials === selectedMaterial;
                    });
                addMarkers(filteredHubs);
            });
        }
    }

    const pieCanvas = document.getElementById('categoryPieChart');
    if (pieCanvas && typeof Chart !== 'undefined' && typeof categoryLabels !== 'undefined' && typeof categoryTotals !== 'undefined') {
        new Chart(pieCanvas, {
            type: 'pie',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryTotals,
                    backgroundColor: ['#2e7d32', '#66bb6a', '#a5d6a7', '#1b5e20', '#81c784']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const barCanvas = document.getElementById('trendsBarChart');
    if (barCanvas && typeof Chart !== 'undefined' && typeof trendYears !== 'undefined' && typeof trendTotals !== 'undefined') {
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
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });
    }

    const settingsForm = document.getElementById('sc-settings-form');
    if (settingsForm) {
        let formChanged = false;
        settingsForm.addEventListener('change', function () {
            formChanged = true;
        });
        settingsForm.addEventListener('submit', function () {
            formChanged = false;
        });
        window.addEventListener('beforeunload', function (event) {
            if (formChanged) {
                event.preventDefault();
                event.returnValue = '';
            }
        });
    }
});
