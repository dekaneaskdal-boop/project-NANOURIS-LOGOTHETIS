<?php
// Φορτώνω τις κοινές συναρτήσεις και ξεκινάω το session μέσω του page.php.
require __DIR__ . '/config/page.php';

// Συνδέομαι στη βάση μέσω του db.php.
require __DIR__ . '/config/db.php';

$error = '';
$email = '';

// Ελέγχω τα στοιχεία όταν πατήσω το κουμπί «Σύνδεση».
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Αφαιρώ τα κενά από την αρχή και το τέλος του email.
    $email = trim($_POST['email'] ?? '');

    // Κρατάω τον κωδικό όπως τον πληκτρολόγησα.
    $password = $_POST['password'] ?? '';

    // Ελέγχω αν το email έχει σωστή μορφή και αν έχω συμπληρώσει κωδικό.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Συμπλήρωσε έγκυρο email και κωδικό.';
    } else {
        // Ψάχνω τον χρήστη με το email του και παίρνω τον ρόλο του με JOIN.
        $q = $pdo->prepare(
            'SELECT u.*, r.role_name
             FROM users u
             JOIN roles r ON r.role_id = u.role_id
             WHERE u.email = ?'
        );

        // Περνάω το email στη θέση του ? και εκτελώ το ερώτημα.
        $q->execute([$email]);

        // Παίρνω τα στοιχεία του χρήστη. Αν δεν βρεθεί, η fetch() επιστρέφει false.
        $user = $q->fetch(PDO::FETCH_ASSOC);

        // Ελέγχω αν ο κωδικός ταιριάζει με το hash που έχω αποθηκεύσει στη βάση.
        if ($user && password_verify($password, $user['password_hash'])) {
            // Δίνω νέο ID στο session μετά την επιτυχημένη σύνδεση.
            session_regenerate_id(true);

            // Κρατάω στο session τα στοιχεία που θα χρειαστώ στο dashboard.
            foreach (['user_id', 'username', 'role_id', 'role_name'] as $key) {
                $_SESSION[$key] = $user[$key];
            }

            // Πηγαίνω στο dashboard και σταματάω την εκτέλεση της σελίδας σύνδεσης.
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Λάθος email ή κωδικός.';
    }
}

// Εμφανίζω την κοινή κεφαλίδα με τίτλο «Σύνδεση».
pageTop('Σύνδεση');
?>

<section class="form-box">
    <h2>Σύνδεση</h2>

    <!-- Μετά την εγγραφή επιστρέφω εδώ από το register.php με την παράμετρο registered=1. -->
    <?php if (isset($_GET['registered'])): ?>
        <p>Η εγγραφή ολοκληρώθηκε. Μπορείς να συνδεθείς.</p>
    <?php endif; ?>

    <!-- Αν υπάρχει λάθος, εμφανίζω το μήνυμα πάνω από τη φόρμα. -->
    <?php if ($error): ?>
        <p class="error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <!-- Στέλνω τα στοιχεία στην ίδια σελίδα με τη μέθοδο POST. -->
    <form class="account-form" method="post">
        <!-- Κρατάω το email στη φόρμα για να μη χρειαστεί να το ξαναγράψω. -->
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required>

        <label for="password">Κωδικός πρόσβασης</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <button type="submit">Σύνδεση</button>
    </form>
</section>

<?php
// Κλείνω τη σελίδα με την κοινή συνάρτηση pageEnd().
pageEnd();
?>