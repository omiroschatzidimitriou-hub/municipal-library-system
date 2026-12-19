<?php

/**
 * Κλάση για τη σύνδεση με τη βάση δεδομένων
 * και τη διαχείριση των στοιχείων των χρηστών.
 */
class UserStore
{
    private PDO $db;

    /**
     * Δημιουργεί τη σύνδεση με τη βάση δεδομένων μέσω PDO.
     */
    public function __construct()
    {
        $dsn = 'mysql:host=127.0.0.1;dbname=municipal_library;charset=utf8mb4';
        $user = 'root';
        $password = '';

        $this->db = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }

    /**
     * Αναζητά τον χρήστη στη βάση με βάση το email του.
     * Χρησιμοποιούμε prepared statements για προστασία από SQL Injection.
     */
    public function findByEmail(string $email): array|false
    {
        $query = $this->db->prepare(
            'SELECT user_id, username, password, role_id FROM users WHERE email = ?'
        );
        $query->execute([$email]);
        return $query->fetch();
    }

    /**
     * Δημιουργεί έναν νέο χρήστη στη βάση δεδομένων.
     * Χρησιμοποιούμε την password_hash ώστε να μην αποθηκεύεται
     * ο πραγματικός κωδικός του χρήστη στη βάση.
     */
    public function create(string $username, string $email, string $password, int $roleId): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = $this->db->prepare(
            'INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)'
        );
        $query->execute([$username, $email, $hash, $roleId]);
    }
}