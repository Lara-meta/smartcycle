
    const map = L.map('sc-map').setView([3.0190, 101.5872], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    let markers = [];

    function addMarkers(hubs) {
        markers.forEach(function(marker) {
            map.removeLayer(marker);
        });
        markers = [];

        hubs.forEach(function(hub) {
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

    document.getElementById('material-filter').addEventListener('change', function() {
        const selectedMaterial = this.value;
        if (selectedMaterial === '') {
            addMarkers(hubData);
        } else {
            const filtered = hubData.filter(function(hub) {
                return hub.Materials === selectedMaterial;
            });
            addMarkers(filtered);
        }
    });
