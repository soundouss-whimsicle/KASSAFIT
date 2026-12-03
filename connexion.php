<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $req = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    $user = $req->fetch(PDO::FETCH_ASSOC);
    // PDO::FETCH_ASSOC veut dire que les résultats seront retournés sous forme de tableau associatif, où les noms des colonnes de la table seront utilisés comme clés du tableau. Cela permet d'accéder facilement aux valeurs des colonnes en utilisant leurs noms.  
    if ($user && password_verify($password, $user['password'])) {
        // password_verify() compare le mot de passe saisi avec le hash stocké. Tu ne peux pas comparer avec ==, car le mot de passe est haché. 
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email']  = $user['email'];
        header("Location: Acceuil.html");
        // permet de rediriger l'utilisateur vers la page d'accueil après une connexion réussie.
        exit;
    } else {
        die("Email ou mot de passe incorrect.");
    }
}
?>