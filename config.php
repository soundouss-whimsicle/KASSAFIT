<?php
    session_start(); 
    // session start permet de démarrer une session PHP, ce qui est nécessaire pour gérer les informations de l'utilisateur tout au long de sa navigation sur le site.
    // une session est un mécanisme qui permet de stocker des informations sur l'utilisateur entre différentes pages web. Cela est particulièrement utile pour les sites web qui nécessitent une authentification ou qui veulent suivre les actions de l'utilisateur.
    try {
        $bdd = new PDO('mysql:host=localhost;dbname=veteshop', 'root', '');
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // set attribute permet de définir le mode de gestion des erreurs pour l'objet PDO. En définissant PDO::ATTR_ERRMODE sur PDO::ERRMODE_EXCEPTION, on indique à PDO de lancer une exception chaque fois qu'une erreur survient lors de l'exécution d'une requête SQL. Cela permet de gérer les erreurs de manière plus efficace et de fournir des messages d'erreur plus détaillés.
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
?>
