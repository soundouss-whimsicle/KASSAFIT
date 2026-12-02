const formulaire = document.getElementById("inscription");
const message = document.getElementById("erreur-inscription");

function estVide(valeur) {
    return valeur.trim() === "";
}

function estEmailValide(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}


function verifierFormulaire() {
    const prenom = document.getElementById("prenom").value;
    const nom = document.getElementById("nom").value;
    const email = document.getElementById("email").value;
    const mdp = document.getElementById("nouveau-mdp").value;
    const confirmation = document.getElementById("confirmation").value;
    const conditions = document.getElementById("conditions").checked;

    if (estVide(prenom) || estVide(nom) || estVide(email) || estVide(mdp)) {
        return "Remplis tous les champs obligatoires.";
    }
    if (!estEmailValide(email)) {
        return "L'adresse e-mail n'est pas valide.";
    }
    if (mdp.length < 8) {
        return "Le mot de passe doit contenir au moins 8 caractères.";
    }
    if (mdp !== confirmation) {
        return "Les deux mots de passe ne sont pas identiques.";
    }
    if (!conditions) {
        return "Tu dois accepter les conditions d'utilisation.";
    }
    return "";
}


formulaire.addEventListener("submit", function (e) {
    const erreur = verifierFormulaire();
    if (erreur !== "") {
        e.preventDefault();
        message.textContent = erreur;
    } else {
        message.textContent = "";
    }
});