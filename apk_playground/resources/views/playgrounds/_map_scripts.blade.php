@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        /* Create a new stacking context for the map container to prevent Leaflet's high z-index
           from bleeding out and overlapping with modals/dropdowns */
        #playground-location-map, #playground-map {
            isolation: isolate;
            z-index: 0;
            position: relative;
        }
        /* Fix Leaflet tiles breaking in Tailwind CSS */
        .leaflet-pane img, 
        .leaflet-tile, 
        .leaflet-marker-icon, 
        .leaflet-marker-shadow {
            max-width: none !important;
            max-height: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapEl = document.getElementById('playground-location-map');
            if (!mapEl) return;

            // Prevent double initialization
            if (mapEl._leaflet_id) {
                return;
            }

            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const addressInput = document.getElementById('address');
            const searchInput = document.getElementById('location-search-input');
            const searchButton = document.getElementById('location-search-button');

            const defaultCenter = [-2.5489, 118.0149]; // Indonesia
            const hasInitial = latInput.value && lngInput.value;
            const initialLat = hasInitial ? parseFloat(latInput.value) : defaultCenter[0];
            const initialLng = hasInitial ? parseFloat(lngInput.value) : defaultCenter[1];

            const map = L.map(mapEl).setView([initialLat, initialLng], hasInitial ? 15 : 5);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            // Fix map size invalidation on load
            setTimeout(() => {
                map.invalidateSize();
            }, 100);

            let marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

            function updateInputsFromMarker(lat, lng, options = { updateAddress: true }) {
                if (latInput) latInput.value = lat.toFixed(7);
                if (lngInput) lngInput.value = lng.toFixed(7);

                if (options.updateAddress && addressInput) {
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data && data.display_name) {
                                addressInput.value = data.display_name;
                            }
                        })
                        .catch(() => {
                            // Silent fail
                        });
                }
            }

            marker.on('dragend', (event) => {
                const position = event.target.getLatLng();
                updateInputsFromMarker(position.lat, position.lng);
            });

            map.on('click', (event) => {
                const { lat, lng } = event.latlng;
                marker.setLatLng([lat, lng]);
                updateInputsFromMarker(lat, lng);
            });

            function searchAddress() {
                if (!searchInput) return;
                const query = searchInput.value.trim();
                if (!query) return;

                fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(results => {
                        if (!Array.isArray(results) || results.length === 0) {
                            alert('Lokasi tidak ditemukan.');
                            return;
                        }
                        const result = results[0];
                        const lat = parseFloat(result.lat);
                        const lng = parseFloat(result.lon);

                        map.setView([lat, lng], 15);
                        marker.setLatLng([lat, lng]);
                        updateInputsFromMarker(lat, lng, { updateAddress: true });
                    })
                    .catch(() => {
                        alert('Gagal mencari lokasi.');
                    });
            }

            if (searchButton) {
                searchButton.addEventListener('click', (event) => {
                    event.preventDefault();
                    searchAddress();
                });
            }

            if (searchInput) {
                searchInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        searchAddress();
                    }
                });
            }

            // Initial setup if no coordinates
            if (!hasInitial && latInput && lngInput) {
                latInput.value = '';
                lngInput.value = '';
            }
        });
    </script>
@endpush
