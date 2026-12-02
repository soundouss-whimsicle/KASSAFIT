<?php
 require 'config.php'; 
// ici on appelle le fichier config.php pour établir la connexion à la base de données et démarrer la session PHP. Cela permet d'utiliser la variable $bdd pour interagir avec la base de données et de gérer les informations de l'utilisateur tout au long de sa navigation sur le site.
// ca permet aussi d'eviter de répéter le code de connexion à la base de données et de démarrage de session dans chaque fichier PHP, ce qui rend le code plus propre et plus facile à maintenir.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // cette ligne teste si la requête HTTP est de type POST, ce qui signifie que le formulaire d'inscription a été soumis. Si c'est le cas, le code à l'intérieur du bloc if sera exécuté pour traiter les données du formulaire.
    // les === servent à vérifier à la fois la valeur et le type de la variable, ce qui est une bonne pratique pour éviter des erreurs inattendues.
    // difference entre == et === : == compare uniquement les valeurs, tandis que === compare à la fois les valeurs et les types. Par exemple, 0 == '0' est vrai, mais 0 === '0' est faux car l'un est un entier et l'autre est une chaîne de caractères.
    // trim() est une fonction PHP qui supprime les espaces blancs (ou d'autres caractères) au début et à la fin d'une chaîne de caractères. Cela est utile pour nettoyer les données saisies par l'utilisateur avant de les traiter ou de les stocker dans la base de données, afin d'éviter des erreurs ou des incohérences.
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $conditions  = $_POST['conditions']; 

    // si l'un des champs requis est vide, on arrête l'exécution du script et on affiche un message d'erreur.
    if ($prenom === '' || $nom === '' || $email === '' || $password === '') {
        die("Tous les champs sont obligatoires.");
        // die sert à arrêter l'exécution du script et à afficher un message d'erreur si l'un des champs requis est vide. Cela empêche l'insertion de données incomplètes dans la base de données.
        // difference avec echo : echo affiche un message mais continue l'exécution du script, tandis que die affiche un message et arrête immédiatement l'exécution du script.
    }
    // si l email n'est pas valide, on arrête l'exécution du script et on affiche un message d'erreur.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Adresse email invalide.");
        // filter_var est une fonction PHP qui permet de valider et de filtrer des données. Dans ce cas, elle est utilisée pour vérifier si l'adresse email fournie par l'utilisateur est valide. FILTER_VALIDATE_EMAIL est un filtre prédéfini qui vérifie si la chaîne de caractères correspond à un format d'adresse email valide.
    }
    if (strlen($password) < 8) {
        die("Le mot de passe doit contenir au moins 8 caractères.");
    }
    if ($password !== $confirm) {
        die("Les mots de passe ne correspondent pas.");
    }
    if (!$conditions) {
        die("Vous devez accepter les conditions d'utilisation.");
    }

    // Vérifier que le nom d'utilisateur ou l'email n'existe pas déjà
    $req = $bdd->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    // ici on execute la requête préparée pour vérifier si l'email existe déjà dans la base de données. Si c'est le cas, on arrête l'exécution du script et on affiche un message d'erreur.
    // [$email] veut dire que la valeur de cette variable est passée en tant que paramètre à la requête préparée.
    if ($req->fetch()) {
        die("Ce nom d'utilisateur ou cet email est déjà utilisé.");
    }

    // Enregistrer avec mot de passe haché
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $req = $bdd->prepare("INSERT INTO utilisateurs (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
    $req->execute([$prenom, $nom, $email, $hash]);

    header("Location: Authentification.html");
    exit;
}
?>