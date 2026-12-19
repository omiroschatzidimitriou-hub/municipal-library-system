<?php
require_once 'account_form.php';
require_once 'validation.php';
require_once 'db.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$email = trim(postText('email'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $password = postText('password');
    $errors = credentialErrors($email, $password);
    if (!$errors) {
        try {
            $users = new UserStore();
            $user = $users->findByEmail($email);
            if ($user && password_verify($password, $user['password'])
                && in_array((int) $user['role_id'], [MEMBER, LIBRARIAN], true)) {
                signIn($user);
                redirect('dashboard.php');
            }
            $errors[] = 'Το email ή ο κωδικός πρόσβασης είναι λάθος.';
        } catch (PDOException $error) {
            $errors[] = 'Η σύνδεση δεν είναι διαθέσιμη αυτή τη στιγμή. Δοκίμασε αργότερα.';
        }
    }
}
accountForm('login', $errors, $email);
