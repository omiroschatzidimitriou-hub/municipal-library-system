<?php
require_once 'account_form.php';
require_once 'validation.php';
require_once 'db.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$username = trim(postText('username'));
$email = trim(postText('email'));
$role = postText('role_id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $password = postText('password');
    $errors = array_merge(
        credentialErrors($email, $password),
        registrationErrors($username, $role, postText('code'))
    );
    if (!$errors) {
        try {
            $users = new UserStore();
            $users->create($username, $email, $password, (int) $role);
            $_SESSION['registered'] = true;
            redirect('login.php');
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
            } else {
                $errors[] = 'Η εγγραφή δεν είναι διαθέσιμη αυτή τη στιγμή. Δοκίμασε αργότερα.';
            }
        }
    }
}
accountForm('register', $errors, $email, $username, $role);
