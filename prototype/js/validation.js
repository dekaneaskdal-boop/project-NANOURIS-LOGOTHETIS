// Βρίσκω τη φόρμα εγγραφής ή σύνδεσης από την κλάση account-form.
const form = document.querySelector('.account-form');

// Αν υπάρχει φόρμα στη σελίδα, ετοιμάζω τον έλεγχο των πεδίων της.
if (form) {
    // Απενεργοποιώ τον αυτόματο έλεγχο κατά την υποβολή,
    // ώστε να καθαρίσω πρώτα τα πεδία και μετά να τα ελέγξω.
    form.noValidate = true;

    // Εκτελώ τον έλεγχο όταν προσπαθώ να υποβάλω τη φόρμα.
    form.addEventListener('submit', function (event) {
        // Επιλέγω μόνο τα πεδία κειμένου και email.
        // Ο κωδικός πρόσβασης παραμένει όπως τον πληκτρολόγησα.
        const fields = form.querySelectorAll('input[type="text"], input[type="email"]');

        // Αφαιρώ τα κενά από την αρχή και το τέλος κάθε πεδίου που επέλεξα.
        for (const field of fields) {
            field.value = field.value.trim();
        }

        // Με το reportValidity() ελέγχω τους κανόνες της HTML, όπως το required.
        // Αν κάποιο πεδίο έχει λάθος, ο browser δείχνει μήνυμα και σταματάω την αποστολή.
        if (!form.reportValidity()) {
            event.preventDefault();
        }
    });
}