<?php
require_once 'layout.php';

/**
 * Εμφανίζει τη φόρμα εγγραφής ή σύνδεσης ανάλογα με τη σελίδα.
 * Εμφανίζει επίσης τα μηνύματα λάθους αν υπάρχουν.
 */
function accountForm(string $page, array $errors, string $email, string $username = '', string $role = ''): void
{
    $register = $page === 'register';
    $title = $register ? 'Εγγραφή' : 'Σύνδεση';
    pageHeader($title, $page);
    ?>
    <div class="wrap form-layout">
        <div class="photo">
            <img src="pictures/shelves.jpg" alt="Διάδρομος με ξύλινα ράφια και βιβλία">
        </div>
        <section>
            <h1><?= $title ?></h1>
            <?php if ($register): ?>
                <p>Δημιούργησε λογαριασμό με τον ειδικό κωδικό που σου έδωσε η βιβλιοθήκη.</p>
            <?php elseif (isset($_SESSION['registered'])): ?>
                <p class="success" role="status">Η εγγραφή ολοκληρώθηκε. Μπορείς τώρα να συνδεθείς.</p>
                <?php unset($_SESSION['registered']); ?>
            <?php else: ?>
                <p>Συνδέσου στον λογαριασμό σου στη βιβλιοθήκη.</p>
            <?php endif; ?>
            <?php if ($errors): ?>
                <ul class="errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form method="post" id="account-form">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <?php if ($register): ?>
                    <label for="username">Όνομα χρήστη</label>
                    <input id="username" name="username" autocomplete="username" required
                           value="<?= escape($username) ?>" aria-describedby="name-help">
                    <small id="name-help">3–50 χαρακτήρες. Γράμματα, αριθμοί, τελεία, παύλα ή κάτω παύλα.</small>
                <?php endif; ?>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="100" required
                       autocomplete="<?= $register ? 'email' : 'username' ?>" value="<?= escape($email) ?>">
                <label for="password">Κωδικός πρόσβασης</label>
                <input id="password" name="password" type="password" required minlength="8"
                       autocomplete="<?= $register ? 'new-password' : 'current-password' ?>"
                       <?= $register ? 'aria-describedby="password-help"' : '' ?>>
                <?php if ($register): ?>
                    <small id="password-help">Τουλάχιστον 8 χαρακτήρες και έως 72 byte.</small>
                    <label for="role_id">Ρόλος</label>
                    <select id="role_id" name="role_id" required>
                        <option value="">Επίλεξε ρόλο</option>
                        <option value="1" <?= $role === '1' ? 'selected' : '' ?>>Μέλος</option>
                        <option value="2" <?= $role === '2' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                    </select>
                    <label for="code">Ειδικός κωδικός εγγραφής</label>
                    <input id="code" name="code" type="password" autocomplete="off" required>
                <?php endif; ?>
                <button class="button" type="submit"><?= $register ? 'Δημιουργία λογαριασμού' : 'Σύνδεση' ?></button>
            </form>
            <?php if ($register): ?>
                <p class="other">Έχεις λογαριασμό; <a href="login.php">Σύνδεση</a></p>
            <?php else: ?>
                <p class="other">Νέος χρήστης; <a href="register.php">Εγγραφή</a></p>
            <?php endif; ?>
        </section>
    </div>
    <?php
    pageFooter();
}