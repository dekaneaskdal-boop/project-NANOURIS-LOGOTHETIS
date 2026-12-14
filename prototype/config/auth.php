<?php
// Φορτώνω μία φορά το page.php, όπου ξεκινάω το session.
require_once __DIR__ . '/page.php';

// Πριν εμφανίσω την προστατευμένη σελίδα, ελέγχω αν υπάρχει user_id στο session.
if (!isset($_SESSION['user_id'])) {
    // Αν δεν έχω συνδεθεί, επιστρέφω στη σελίδα σύνδεσης.
    header('Location: login.php');
    exit;
}

// Στο $role δίνω τον ρόλο που απαιτεί η σελίδα, π.χ. requireRole('Μέλος').
function requireRole($role) {
    // Συγκρίνω τον ρόλο που έχω στο session με τον ρόλο που απαιτεί η σελίδα.
    if ($_SESSION['role_name'] !== $role) {
        // Αν οι ρόλοι διαφέρουν, επιστρέφω HTTP 403 (απαγορευμένη πρόσβαση).
        http_response_code(403);

        // Εμφανίζω το μήνυμα της εκφώνησης και σταματάω την εκτέλεση.
        exit('Forbidden Action');
    }
}