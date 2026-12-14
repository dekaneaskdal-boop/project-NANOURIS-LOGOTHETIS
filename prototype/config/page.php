<?php
// Ξεκινάω ή συνεχίζω το session για να βλέπω αν έχω συνδεθεί.
session_start();

// Χρησιμοποιώ την e() όταν εμφανίζω κείμενο μέσα στην HTML.
// Μετατρέπω ειδικούς χαρακτήρες, όπως τα <, > και τα εισαγωγικά, σε οντότητες HTML.
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Με την pageTop() εμφανίζω την ίδια κεφαλίδα και το ίδιο μενού σε όλες τις σελίδες.
// Στο $title δίνω τον τίτλο της σελίδας. Αν χρειάζομαι χάρτη, δίνω και true στο $map.
function pageTop($title, $map = false) {
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">

    <!-- Προσαρμόζω τη σελίδα στο πλάτος της οθόνης, ώστε να διαβάζεται και στο κινητό. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Εμφανίζω τον τίτλο που έδωσα στην pageTop() στην καρτέλα του browser. -->
    <title><?= e($title) ?> | Δημοτική Βιβλιοθήκη</title>

    <!-- Φορτώνω το κοινό αρχείο CSS της εφαρμογής. -->
    <link rel="stylesheet" href="css/style.css">

    <?php if ($map): ?>
        <!-- Φορτώνω πρώτα το Leaflet και μετά το map.js που το χρησιμοποιεί. -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script defer src="js/map.js"></script>
    <?php endif; ?>

    <!-- Με το defer εκτελώ τον έλεγχο της φόρμας αφού ο browser διαβάσει την HTML. -->
    <script defer src="js/validation.js"></script>
</head>
<body>
    <header>
        <h1>Δημοτική Βιβλιοθήκη</h1>

        <nav>
            <a href="index.php">Αρχική</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Αν έχω συνδεθεί, εμφανίζω τον σύνδεσμο για το dashboard. -->
                <a href="dashboard.php">Ο λογαριασμός μου</a>
            <?php else: ?>
                <!-- Ως επισκέπτης βλέπω τις επιλογές εγγραφής και σύνδεσης. -->
                <a href="register.php">Εγγραφή</a>
                <a href="login.php">Σύνδεση</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Ανοίγω το main εδώ για να μπει μέσα το περιεχόμενο της κάθε σελίδας. -->
    <main>
<?php
}

// Καλώ την pageEnd() στο τέλος κάθε σελίδας για να κλείσω τα στοιχεία που άνοιξα.
function pageEnd() {
    echo '</main></body></html>';
}