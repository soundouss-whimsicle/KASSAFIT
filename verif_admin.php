<?php
/**
 * ============================================================
 * Fichier : verif_admin.php
 * Rôle    : « gardien » des pages admin : réservé au rôle admin.
 * Utilisé : par admin.php, ajouter_produit.php, modifier_produit.php,
 *           supprimer_produit.php (require avant tout affichage).
 * ============================================================
 */

// --- Session (cours) ------------------------------------------
// Récupère l'utilisateur connecté avant tout affichage.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- Contrôle d'accès -----------------------------------------
// Variables de session (cours) : seules les personnes connectées ET admin entrent.
// TODO (équipe) : connexion.php ne remplit pas encore $_SESSION['role'],
// et la table utilisateurs n'a pas de colonne « role ».
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: Authentification.html');
    exit;
}
