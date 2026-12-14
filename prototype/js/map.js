// Βάζω μια ενδεικτική θέση της βιβλιοθήκης στο κέντρο της Αθήνας.
const position = [37.9755, 23.7348];

// Ελέγχω αν φορτώθηκε η βιβλιοθήκη Leaflet.
if (typeof L === 'undefined') {
    // Αν δεν φορτώθηκε, εμφανίζω ένα μήνυμα στη θέση του χάρτη.
    document.getElementById('map').textContent = 'Ο χάρτης χρειάζεται σύνδεση στο διαδίκτυο.';
} else {
    // Εμφανίζω τον χάρτη στο div με id="map" και τον κεντράρω στη θέση που επέλεξα.
    const map = L.map('map').setView(position, 16);

    // Φορτώνω τον χάρτη από το OpenStreetMap και εμφανίζω την πηγή του.
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Βάζω τον δείκτη στην ίδια θέση και ορίζω το κείμενο που βλέπω όταν τον πατήσω.
    L.marker(position)
        .addTo(map)
        .bindPopup('Δημοτική Βιβλιοθήκη');
}