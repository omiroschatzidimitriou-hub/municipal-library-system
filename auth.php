<?php
const MEMBER = 1;
const LIBRARIAN = 2;

session_name('alkyoni_part_a');
session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

/**
 * Παίρνει τα δεδομένα που έχει συμπληρώσει ο χρήστης στη φόρμα.
 */
function postText(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

/**
 * Μεταφέρει τον χρήστη σε άλλη σελίδα.
 */
function redirect(string $page): void
{
    header("Location: $page", true, 303);
    exit;
}

/**
 * Ελέγχει αν το token της φόρμας είναι έγκυρο.
 */
function checkToken(): void
{
    if (!hash_equals($_SESSION['csrf'], postText('csrf'))) {
        http_response_code(403);
        exit('Η φόρμα έληξε. Ανανεώστε τη σελίδα και δοκιμάστε ξανά.');
    }
}

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος και έχει έγκυρο ρόλο.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])
        && in_array($_SESSION['role_id'], [MEMBER, LIBRARIAN], true);
}

/**
 * Αν ο χρήστης δεν είναι συνδεδεμένος, τον στέλνει στη σελίδα σύνδεσης.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * Καθορίζει ποιες ενότητες μπορεί να χρησιμοποιήσει ο χρήστης
 * ανάλογα με τον ρόλο του.
 */
function allowedSections(): array
{
    requireLogin();
    if ($_SESSION['role_id'] === MEMBER) {
        return [
            'catalogue' => 'Κατάλογος βιβλίων',
            'reservations' => 'Οι κρατήσεις μου',
            'loans' => 'Οι δανεισμοί μου'
        ];
    }

    return [
        'manage_books' => 'Διαχείριση βιβλίων',
        'manage_reservations' => 'Διαχείριση κρατήσεων',
        'manage_loans' => 'Διαχείριση δανεισμών'
    ];
}

/**
 * Αποθηκεύει τα στοιχεία του χρήστη στο session μετά τη σύνδεση.
 */
function signIn(array $user): void
{
    session_regenerate_id(true);
    $_SESSION = [
        'user_id' => (int) $user['user_id'],
        'username' => $user['username'],
        'role_id' => (int) $user['role_id'],
        'csrf' => bin2hex(random_bytes(32))
    ];
}