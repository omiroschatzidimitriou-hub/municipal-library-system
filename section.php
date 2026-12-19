<?php
require_once 'layout.php';

// Παίρνουμε τις ενότητες που επιτρέπονται για τον ρόλο του χρήστη.
$menu = allowedSections();
$page = $_GET['page'] ?? '';

// Αν ο χρήστης δεν έχει πρόσβαση στην ενότητα, εμφανίζεται Forbidden Action.
if (!is_string($page) || !isset($menu[$page])) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Forbidden Action');
}

$title = $menu[$page];
pageHeader($title, 'section');
?>
<div class="wrap section-page">
    <a href="dashboard.php">← Επιστροφή στον πίνακα χρήστη</a>
    <h1><?= escape($title) ?></h1>
    <p>Η ενότητα θα είναι διαθέσιμη στο Β΄ Μέρος της εφαρμογής.</p>
</div>
<?php pageFooter(); ?>