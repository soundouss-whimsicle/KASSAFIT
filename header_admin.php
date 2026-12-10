<?php
/**
 * ============================================================
 * Fichier : header_admin.php
 * Rôle    : début commun (HTML) des pages d'administration.
 * Utilisé : par toutes les pages admin (include).
 * Attend  : la variable $titrePageAdmin (titre de la page).
 * ============================================================
 */

// include : récupère le titre défini par la page admin.
$titrePageAdmin = isset($titrePageAdmin) ? $titrePageAdmin : 'Administration KASSAFIT';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePageAdmin, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?= htmlspecialchars($titrePageAdmin, ENT_QUOTES, 'UTF-8') ?></h1>
        <nav aria-label="Menu d'administration">
            <a href="admin.php">Produits</a>
            <a href="ajouter_produit.php">Ajouter</a>
            <a href="Acceuil.html">Retour au site</a>
        </nav>
    </header>
    <main class="administration">
