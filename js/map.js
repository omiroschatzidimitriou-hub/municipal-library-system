// Ορίζουμε τα όρια του χάρτη και τις συντεταγμένες της βιβλιοθήκης.
const bounds = [[37.9882, 23.7215], [37.9982, 23.7380]];
const position = [37.99317, 23.72972];

// Δημιουργούμε τον χάρτη με τη βιβλιοθήκη Leaflet.
const libraryMap = L.map('map', {
    minZoom: 16,
    maxZoom: 18,
    maxBounds: bounds,
    scrollWheelZoom: false,
    zoomControl: false
}).setView(position, 17);

// Προσθέτουμε τα κουμπιά μεγέθυνσης και σμίκρυνσης.
L.control.zoom({ zoomInTitle: 'Μεγέθυνση', zoomOutTitle: 'Σμίκρυνση' }).addTo(libraryMap);

// Φορτώνουμε την εικόνα του χάρτη από τα τοπικά αρχεία.
L.imageOverlay('pictures/victoria.svg', bounds, {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>'
}).addTo(libraryMap);

// Προσθέτουμε ένα marker που δείχνει την τοποθεσία της βιβλιοθήκης.
L.marker(position, { alt: 'Δημοτική Βιβλιοθήκη Αλκυόνη' })
    .addTo(libraryMap)
    .bindPopup('Δημοτική Βιβλιοθήκη Αλκυόνη<br>Ενδεικτική τοποθεσία');