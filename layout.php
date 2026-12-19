<?php
require_once 'auth.php';

/**
 * Χρησιμοποιούμε την htmlspecialchars για προστασία 
 * Έτσι τα στοιχεία του χρήστη εμφανίζονται σαν απλό κείμενο
 * και όχι σαν κώδικας HTML.
 */
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Εμφανίζει το πάνω μέρος της σελίδας και το μενού πλοήγησης.
 * Φορτώνει τα απαραίτητα αρχεία ανάλογα με τη σελίδα.
 */
function pageHeader(string $title, string $page): void
{
    ?>
    <!doctype html>
    <html lang="el">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= escape($title) ?> | Δημοτική Βιβλιοθήκη Αλκυόνη</title>
        <link rel="icon" href="pictures/book.svg">
        <?php if ($page === 'home'): ?>
            <link rel="stylesheet" href="leaflet/leaflet.css">
            <script src="leaflet/leaflet.js" defer></script>
            <script src="js/map.js" defer></script>
        <?php elseif ($page === 'login' || $page === 'register'): ?>
            <script src="js/validation.js" defer></script>
        <?php endif; ?>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
    <a class="skip" href="#main">Μετάβαση στο περιεχόμενο</a>
    <header>
        <div class="wrap top">
            <a class="brand" href="index.php">
                <img src="pictures/book.svg" width="50" height="48" alt="">
                <span>Αλκυόνη<small>Δημοτική Βιβλιοθήκη</small></span>
            </a>
            <nav aria-label="Κύρια πλοήγηση">
                <a href="index.php" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>Αρχική</a>
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" <?= $page === 'dashboard' ? 'aria-current="page"' : '' ?>>Πίνακας χρήστη</a>
                    <form method="post" action="logout.php">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                        <button class="button outline">Αποσύνδεση</button>
                    </form>
                <?php else: ?>
                    <a class="section-link" href="index.php#services">Υπηρεσίες</a>
                    <a class="section-link" href="index.php#visit">Επίσκεψη</a>
                    <a class="login-link" href="login.php" <?= $page === 'login' ? 'aria-current="page"' : '' ?>>Σύνδεση</a>
                    <a class="button" href="register.php" <?= $page === 'register' ? 'aria-current="page"' : '' ?>>Εγγραφή</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main id="main">
    <?php
}

/**
 * Εμφανίζει το κάτω μέρος της σελίδας και κλείνει την HTML.
 */
function pageFooter(): void
{
    ?>
    </main>
    <footer>
        <div class="wrap">
            <strong>Δημοτική Βιβλιοθήκη Αλκυόνη</strong>
            <span>Εκπαιδευτική εφαρμογή με υποθετικά στοιχεία βιβλιοθήκης.</span>
        </div>
    </footer>
    </body>
    </html>
    <?php
}