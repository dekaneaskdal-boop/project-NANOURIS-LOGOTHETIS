<?php

$host = '127.0.0.1';    // Τρέχω τη βάση τοπικά στον υπολογιστή μου.
$port = 3308;           // Στο XAMPP χρησιμοποιώ την πόρτα 3308 για τη MariaDB.
$database = 'library';  // Εδώ βάζω το όνομα της βάσης που δημιούργησα.
$username = 'root';     // Συνδέομαι στη βάση ως root.
$password = '';         // Αφήνω τον κωδικό κενό στο τοπικό XAMPP.

// Ορίζω τα στοιχεία σύνδεσης και χρησιμοποιώ utf8mb4 για τα ελληνικά.
$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

// Ανοίγω τη σύνδεση και χρησιμοποιώ το $pdo για τα ερωτήματά μου.
$pdo = new PDO($dsn, $username, $password);