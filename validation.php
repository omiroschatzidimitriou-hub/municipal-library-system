<?php

/**
 * Ελέγχει αν το email και ο κωδικός πρόσβασης είναι έγκυρα.
 * Ο έλεγχος γίνεται και στην PHP γιατί ο χρήστης μπορεί
 * να απενεργοποιήσει τη JavaScript.
 */
function credentialErrors(string $email, string $password): array
{
    $errors = [];
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Συμπλήρωσε έγκυρο email έως 100 χαρακτήρες.';
    }
    $validLength = preg_match('/^.{8,}$/us', $password) && strlen($password) <= 72;
    $hasText = preg_match('/\S/u', $password);
    if (!$validLength || !$hasText || str_contains($password, "\0")) {
        $errors[] = 'Ο κωδικός χρειάζεται τουλάχιστον 8 χαρακτήρες και έως 72 byte.';
    }
    return $errors;
}

/**
 * Ελέγχει το όνομα χρήστη, τον ρόλο και τον ειδικό κωδικό εγγραφής.
 * Κάθε ρόλος έχει διαφορετικό ειδικό κωδικό, όπως ζητάει η εκφώνηση.
 */
function registrationErrors(string $username, string $role, string $code): array
{
    $errors = [];
    if (!preg_match('/^[\p{L}\p{N}_.-]{3,50}$/uD', $username)) {
        $errors[] = 'Το όνομα χρειάζεται 3–50 γράμματα, αριθμούς, τελείες, παύλες ή κάτω παύλες.';
    }
    $codes = [MEMBER => 'MEMB2026', LIBRARIAN => 'LIBR2026'];
    if (!isset($codes[$role])) {
        $errors[] = 'Διάλεξε έναν από τους δύο ρόλους.';
    } elseif ($code !== $codes[$role]) {
        $errors[] = 'Ο ειδικός κωδικός δεν αντιστοιχεί στον ρόλο που επέλεξες.';
    }
    return $errors;
}