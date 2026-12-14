<?php
// Φορτώνω τις κοινές συναρτήσεις της σελίδας και τη σύνδεση με τη βάση.
require __DIR__ . '/config/page.php';
require __DIR__ . '/config/db.php';

// Αρχικά αφήνω κενά τα στοιχεία της φόρμας και το μήνυμα λάθους.
$error = '';
$name = '';
$email = '';
$role = '';

// Αντιστοιχίζω κάθε ρόλο στον ειδικό κωδικό εγγραφής που δίνει η εκφώνηση.
$codes = [
    'Μέλος' => 'MEMB2026',
    'Βιβλιοθηκονόμος' => 'LIBR2026'
];

// Ελέγχω τα στοιχεία όταν πατήσω το κουμπί «Εγγραφή».
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Αφαιρώ τα περιττά κενά από το όνομα, το email και τον ειδικό κωδικό.
    // Κρατάω το προσωπικό password ακριβώς όπως το πληκτρολόγησα.
    $name = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $code = trim($_POST['code'] ?? '');

    // Ελέγχω ότι το όνομα έχει από 1 έως 50 χαρακτήρες και ότι συμπλήρωσα password.
    if ($name === '' || mb_strlen($name) > 50 || $password === '') {
        $error = 'Συμπλήρωσε όνομα χρήστη (έως 50 χαρακτήρες) και κωδικό.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $error = 'Γράψε έγκυρο email.';
    } elseif (!isset($codes[$role]) || $codes[$role] !== $code) {
        // Απορρίπτω την εγγραφή αν ο ρόλος ή ο ειδικός κωδικός είναι λάθος.
        $error = 'Ο κωδικός εγγραφής δεν ταιριάζει στον ρόλο.';
    } else {
        // Βρίσκω το role_id που αντιστοιχεί στο όνομα του ρόλου που επέλεξα.
        $q = $pdo->prepare('SELECT role_id FROM roles WHERE role_name = ?');
        $q->execute([$role]);
        $roleId = $q->fetchColumn();

        // Αν η αναζήτηση δεν βρει τον ρόλο, η fetchColumn() επιστρέφει false.
        if ($roleId === false) {
            $error = 'Χρειάζεται εισαγωγή των ρόλων στη βάση.';
        } else {
            try {
                // Δημιουργώ το hash του προσωπικού κωδικού πρόσβασης.
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                // Προσθέτω τον χρήστη στον πίνακα users με το ID του ρόλου του.
                $q = $pdo->prepare(
                    'INSERT INTO users (username, email, password_hash, role_id)
                     VALUES (?, ?, ?, ?)'
                );

                // Περνάω τις τέσσερις τιμές με την ίδια σειρά που έχουν οι στήλες.
                $q->execute([$name, $email, $passwordHash, $roleId]);

                // Πηγαίνω στη σύνδεση, όπου το registered=1 εμφανίζει μήνυμα επιτυχίας.
                header('Location: login.php?registered=1');
                exit;
            } catch (PDOException $ex) {
                // Στον πίνακα users το email είναι UNIQUE.
                // Αν το email υπάρχει ήδη, η MariaDB επιστρέφει τον κωδικό 1062.
                if (($ex->errorInfo[1] ?? 0) == 1062) {
                    $error = 'Το email χρησιμοποιείται ήδη.';
                } else {
                    $error = 'Η εγγραφή δεν ολοκληρώθηκε.';
                }
            }
        }
    }
}

// Εμφανίζω την κοινή κεφαλίδα με τίτλο «Εγγραφή».
pageTop('Εγγραφή');
?>

<section class="form-box">
    <h2>Εγγραφή</h2>

    <!-- Αν προέκυψε λάθος, εμφανίζω το μήνυμα πάνω από τη φόρμα. -->
    <?php if ($error): ?>
        <p class="error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <!-- Στέλνω τα στοιχεία στην ίδια σελίδα με τη μέθοδο POST. -->
    <form class="account-form" method="post">
        <!-- Αν γίνει λάθος, κρατάω το όνομα και το email για να μη χρειαστεί να τα ξαναγράψω. -->
        <label for="username">Όνομα χρήστη</label>
        <input id="username" name="username" type="text" maxlength="50" value="<?= e($name) ?>" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="150" value="<?= e($email) ?>" required>

        <label for="password">Κωδικός πρόσβασης</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>

        <label for="role">Ρόλος</label>
        <select id="role" name="role" required>
            <option value="">Επίλεξε ρόλο</option>

            <!-- Παίρνω τα ονόματα των ρόλων από τον πίνακα $codes και κρατάω την επιλογή μου. -->
            <?php foreach (array_keys($codes) as $option): ?>
                <option value="<?= e($option) ?>" <?= $role === $option ? 'selected' : '' ?>>
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="code">Ειδικός κωδικός εγγραφής</label>
        <input id="code" name="code" type="text" required>

        <button type="submit">Εγγραφή</button>
    </form>
</section>

<?php
// Κλείνω τη σελίδα με την κοινή συνάρτηση pageEnd().
pageEnd();
?>