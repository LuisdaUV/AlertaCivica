window.AlertaCivicaMaps = {
    create(element, options = {}) {
        if (!window.L) return null;

        const map = L.map(element, options).setView([3.4216, -76.5205], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);

        return map;
    },

    pin(color, count = 1) {
        const pin = document.createElement('span');
        pin.className = 'ac-category-pin';
        pin.style.setProperty('--map-category-color', color);
        pin.textContent = count > 1 ? (count > 99 ? '99+' : String(count)) : '•';

        return L.divIcon({
            html: pin,
            className: 'ac-map-marker',
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -16],
        });
    },
};
