<?php
/**
 * ============================================================
 * Fichier : se_deconnecter.php
 * Rôle    : déconnecte l'utilisateur (détruit la session).
 * Utilise : config.php
 * ============================================================
 */

require_once __DIR__ . '/config.php';

// --- Déconnexion ----------------------------------------------
session_destroy();

// Redirection vers l'accueil (la page d'accueil du site est Acceuil.html).
header('Location: Acceuil.html');
exit;
