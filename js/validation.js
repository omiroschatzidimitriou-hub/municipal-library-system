const form = document.getElementById('account-form');
const fields = form.elements;
form.noValidate = true;

/**
 * Ελέγχει τα στοιχεία που συμπληρώνει ο χρήστης πριν
 * σταλούν στον server και εμφανίζει μηνύματα λάθους.
 */
function validateForm(event) {
    // Έλεγχος εγκυρότητας και μήκους του email.
    fields.email.value = fields.email.value.trim();
    const email = fields.email.value;
    const validEmail = /^[^\s@]+@[^\s@.]+(\.[^\s@.]+)+$/.test(email)
        && fields.email.validity.typeMismatch === false && email.length <= 100;
    fields.email.setCustomValidity(validEmail ? '' : 'Συμπλήρωσε έγκυρο email έως 100 χαρακτήρες.');

    // Έλεγχος του μήκους του κωδικού πρόσβασης.
    const password = fields.password.value;
    const validPassword = Array.from(password).length >= 8 && password.trim() !== ''
        && new TextEncoder().encode(password).length <= 72;
    fields.password.setCustomValidity(validPassword ? '' :
        'Ο κωδικός χρειάζεται τουλάχιστον 8 χαρακτήρες και έως 72 byte.');

    // Οι παρακάτω έλεγχοι γίνονται μόνο στη φόρμα εγγραφής.
    if (fields.username) {
        fields.username.value = fields.username.value.trim();
        const validName = /^[\p{L}\p{N}_.-]{3,50}$/u.test(fields.username.value);
        fields.username.setCustomValidity(validName ? '' : 'Χρησιμοποίησε 3–50 γράμματα, αριθμούς, τελείες, παύλες ή κάτω παύλες.');
        fields.role_id.setCustomValidity(['1', '2'].includes(fields.role_id.value) ? '' : 'Επίλεξε ρόλο.');
        fields.code.setCustomValidity(fields.code.value.trim() ? '' : 'Συμπλήρωσε τον ειδικό κωδικό.');
    }

    // Αν υπάρχουν λάθη, δεν επιτρέπεται η υποβολή της φόρμας.
    if (!form.reportValidity()) {
        event.preventDefault();
    }
}

// Εκτελεί τον έλεγχο κάθε φορά που υποβάλλεται η φόρμα.
form.addEventListener('submit', validateForm);