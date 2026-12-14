
CREATE TABLE roles (             -- 1. Ρόλοι χρηστών
    role_id INT AUTO_INCREMENT PRIMARY KEY,    -- Αυτόματος αριθμός για κάθε ρόλο
    role_name VARCHAR(30) NOT NULL UNIQUE      -- Όνομα ρόλου, π.χ. Μέλος ή Βιβλιοθηκονόμος
);                                             -- Τέλος πίνακα roles

-- Προσθέτω τους δύο ρόλους όταν εγκαθιστώ τη βάση.
INSERT IGNORE INTO roles (role_name) VALUES ('Μέλος'), ('Βιβλιοθηκονόμος');

CREATE TABLE users (             -- 2. Εγγεγραμμένοι χρήστες
    user_id INT AUTO_INCREMENT PRIMARY KEY,    -- Αυτόματος αριθμός για κάθε χρήστη
    username VARCHAR(50) NOT NULL,             -- Όνομα χρήστη
    email VARCHAR(150) NOT NULL UNIQUE,        -- Μοναδικό email για τη σύνδεση
    password_hash VARCHAR(255) NOT NULL,       -- Το hash του κωδικού που δημιουργεί η PHP
    role_id INT NOT NULL,                      -- Ο ρόλος που έχει ο χρήστης
    FOREIGN KEY (role_id) REFERENCES roles(role_id)  -- Ο ρόλος πρέπει να υπάρχει στον πίνακα roles
);                                             -- Τέλος πίνακα users

CREATE TABLE  books (             -- 3. Βιβλία της βιβλιοθήκης
    book_id INT AUTO_INCREMENT PRIMARY KEY,    -- Ξεχωριστός αριθμός για κάθε φυσικό αντίτυπο
    title VARCHAR(200) NOT NULL,               -- Τίτλος βιβλίου
    author VARCHAR(150) NOT NULL               -- Συγγραφέας βιβλίου
);                                             -- Τέλος πίνακα books

CREATE TABLE reservations (         -- 4. Κρατήσεις βιβλίων
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,   -- Αυτόματος αριθμός κράτησης
    user_id INT NOT NULL,                      -- Ποιος έκανε την κράτηση
    book_id INT NOT NULL,                      -- Ποιο αντίτυπο κράτησε
    reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- Πότε έγινε η κράτηση
    status VARCHAR(20) NOT NULL DEFAULT 'active',     -- Κάθε νέα κράτηση ξεκινά ως ενεργή
    FOREIGN KEY (user_id) REFERENCES users(user_id),  -- Σύνδεση κράτησης με χρήστη
    FOREIGN KEY (book_id) REFERENCES books(book_id)   -- Σύνδεση κράτησης με αντίτυπο
);                                             -- Τέλος πίνακα reservations

CREATE TABLE loans (             -- 5. Δανεισμοί βιβλίων
    loan_id INT AUTO_INCREMENT PRIMARY KEY,    -- Αυτόματος αριθμός δανεισμού
    user_id INT NOT NULL,                      -- Ποιος δανείστηκε το αντίτυπο
    book_id INT NOT NULL,                      -- Ποιο αντίτυπο δανείστηκε
    loaned_at DATE NOT NULL,                   -- Ημερομηνία δανεισμού
    due_at DATE NOT NULL,                      -- Προθεσμία επιστροφής
    returned_at DATE DEFAULT NULL,             -- Μένει κενό μέχρι να επιστραφεί το αντίτυπο
    FOREIGN KEY (user_id) REFERENCES users(user_id),  -- Σύνδεση δανεισμού με χρήστη
    FOREIGN KEY (book_id) REFERENCES books(book_id)   -- Σύνδεση δανεισμού με αντίτυπο
);                                             -- Τέλος πίνακα loans