<?php
require_once 'layout.php';
$menu = allowedSections();
$roleName = $_SESSION['role_id'] === MEMBER ? 'Μέλος' : 'Βιβλιοθηκονόμος';

pageHeader('Πίνακας χρήστη', 'dashboard');
?>
<div class="wrap panel">
    <section>
        <p class="eyebrow">Πίνακας χρήστη</p>
        <h1>Καλώς ήρθες, <?= escape($_SESSION['username']) ?>!</h1>
        <p>Ρόλος λογαριασμού <strong><?= $roleName ?></strong></p>
        <nav class="menu" aria-label="Ενότητες χρήστη">
            <?php foreach ($menu as $page => $label): ?>
                <a href="section.php?page=<?= $page ?>"><?= $label ?> <span aria-hidden="true">→</span></a>
            <?php endforeach; ?>
        </nav>
    </section>
    <div class="photo">
        <img src="pictures/reading-room.jpg" alt="Βιβλία στο αναγνωστήριο">
    </div>
</div>
<?php pageFooter(); ?>
