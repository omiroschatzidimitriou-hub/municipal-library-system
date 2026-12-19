<?php
require_once 'layout.php';
pageHeader('Αρχική', 'home');
?>
<section class="hero">
    <div class="wrap intro">
        <div>
            <p class="eyebrow">Πλατεία Βικτωρίας, Αθήνα</p>
            <h1>Δημοτική Βιβλιοθήκη<br>Αλκυόνη</h1>
            <p>Ένας χώρος για διάβασμα και συνάντηση στη γειτονιά μας. Βρες το επόμενο βιβλίο σου ή διάβασε με την ησυχία σου στο αναγνωστήριο.</p>
            <div class="actions">
                <?php if (isLoggedIn()): ?>
                    <a class="button" href="dashboard.php">Πίνακας χρήστη <span aria-hidden="true">→</span></a>
                <?php else: ?>
                    <a class="button" href="register.php">Γίνε μέλος <span aria-hidden="true">→</span></a>
                <?php endif; ?>
                <a class="jump" href="#visit">Ωράριο και χάρτης <span aria-hidden="true">↓</span></a>
            </div>
        </div>
        <div class="photo">
            <img src="pictures/reading-room.jpg" width="1500" height="1000" alt="Φωτεινός χώρος ανάγνωσης με βιβλία και ξύλινα ράφια">
        </div>
    </div>
</section>
<section class="wrap" id="services">
    <h2>Υπηρεσίες</h2>
    <div class="services">
        <div>
            <svg viewBox="0 0 32 32" aria-hidden="true">
                <path d="M3 5h6v22H3zM9 5h6v22H9zM3 10h6m0 12h6M17 7l6-2 6 20-6 2zM21 21l6-2"/>
            </svg>
            <h3>Δανεισμός βιβλίων</h3>
            <p>Με την κάρτα μέλους δανείζεσαι βιβλία από την παιδική συλλογή και τη συλλογή ενηλίκων.</p>
        </div>
        <div>
            <svg viewBox="0 0 32 32" aria-hidden="true">
                <path d="M3 27h15m-8 0L5 15 14 6l4 4M14 15 22 7q6 2 6 10H16zM20 17a3 3 0 0 0 6 0M19 26l-1 2m6-3v3m4-4 2 2"/>
            </svg>
            <h3>Αναγνωστήριο</h3>
            <p>Χρησιμοποίησε δωρεάν τις θέσεις μελέτης και το ασύρματο δίκτυο, ακόμη και χωρίς εγγραφή.</p>
        </div>
        <div>
            <svg viewBox="0 0 32 32" aria-hidden="true">
                <path d="M4 5h24v17H16l-7 6v-6H4zM10 11h12M10 16h8"/>
            </svg>
            <h3>Λέσχη ανάγνωσης</h3>
            <p>Κάθε μήνα συζητάμε ένα βιβλίο. Ρώτησε στη βιβλιοθήκη για τον επόμενο τίτλο και τη συνάντηση.</p>
        </div>
    </div>
</section>
<section class="wrap visit" id="visit">
    <img src="pictures/shelves.jpg" width="1500" height="2627" alt="Σειρές βιβλίων στη συλλογή" loading="lazy">
    <div>
        <h2>Η επίσκεψή σου</h2>
        <p>Πλατεία Βικτωρίας, Αθήνα<br><small>Ενδεικτική τοποθεσία και ωράριο</small></p>
        <dl>
            <div><dt>Δευτέρα – Παρασκευή</dt><dd>09:00 – 19:00</dd></div>
            <div><dt>Σάββατο</dt><dd>10:00 – 14:00</dd></div>
            <div><dt>Κυριακή</dt><dd>Κλειστά</dd></div>
        </dl>
        <a href="https://www.openstreetmap.org/?mlat=37.99317&amp;mlon=23.72972#map=17/37.99317/23.72972">Άνοιγμα στο OpenStreetMap <span aria-hidden="true">→</span></a>
    </div>
    <div id="map" role="region" aria-label="Χάρτης της βιβλιοθήκης">
        <noscript>Ενεργοποίησε τη JavaScript για να δεις τον χάρτη.</noscript>
    </div>
</section>
<?php pageFooter(); ?>
