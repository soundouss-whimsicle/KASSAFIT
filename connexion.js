
/* ===== Éléments de la page ===== */

const formulaire = document.getElementById("connexion");
const message = document.getElementById("erreur");

/* ===== Validation de l'email ===== */

function estEmailValide(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

/* ===== Vérification du formulaire ===== */

function verifierFormulaire() {
    const email = document.getElementById("email").value.trim();
    const mdp = document.getElementById("password").value;

    if (email === "" || mdp === "") {
        return "Remplis tous les champs.";
    }

    if (!estEmailValide(email)) {
        return "L'adresse e-mail n'est pas valide.";
    }

    return "";
}

/* ===== Envoi du formulaire ===== */

formulaire.addEventListener("submit", function(e) {
    const erreur = verifierFormulaire();

    if (erreur !== "") {
        e.preventDefault();
        message.textContent = erreur;
    } else {
        message.textContent = "";
    }
});
