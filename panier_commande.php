<?php
/**
 * ============================================================
 * Fichier : panier_commande.php
 * Rôle    : fonctions d'accès aux tables panier, ligne_panier,
 *           commande et ligne_commande.
 * Utilise : db.php (getPDO)
 * Note    : pour l'instant, le panier du site fonctionne avec le
 *           localStorage (panier.js) ; ces fonctions ne sont pas encore appelées.
 * ============================================================
 */

require_once __DIR__ . '/db.php';

/* ============================================================
 * PANIER
 * ============================================================ */

/** Récupère le panier de l'utilisateur (ou de la session), le crée s'il n'existe pas. */
function getOrCreatePanier(?int $idUtilisateur, ?string $sessionId): int
{
    $pdo = getPDO();

    if ($idUtilisateur !== null) {
        $stmt = $pdo->prepare('SELECT id_panier FROM panier WHERE id_utilisateur = ? LIMIT 1');
        $stmt->execute([$idUtilisateur]);
    } else {
        $stmt = $pdo->prepare('SELECT id_panier FROM panier WHERE session_id = ? AND id_utilisateur IS NULL LIMIT 1');
        $stmt->execute([$sessionId]);
    }

    $id = $stmt->fetchColumn();
    if ($id) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO panier (id_utilisateur, session_id) VALUES (?, ?)');
    $stmt->execute([$idUtilisateur, $sessionId]);
    return (int) $pdo->lastInsertId();
}

/** Ajoute un produit au panier (incrémente la quantité si la ligne existe déjà). */
function ajouterAuPanier(int $idPanier, int $idProduit, ?int $idTaille, int $quantite = 1): void
{
    $pdo = getPDO();

    // <=> : comparaison compatible avec NULL.
    $stmt = $pdo->prepare(
        'SELECT id_ligne_panier FROM ligne_panier
         WHERE id_panier = ? AND id_produit = ? AND id_taille <=> ?'
    );
    $stmt->execute([$idPanier, $idProduit, $idTaille]);
    $idLigne = $stmt->fetchColumn();

    if ($idLigne) {
        $pdo->prepare('UPDATE ligne_panier SET quantite = quantite + ? WHERE id_ligne_panier = ?')
            ->execute([$quantite, $idLigne]);
    } else {
        $pdo->prepare(
            'INSERT INTO ligne_panier (id_panier, id_produit, id_taille, quantite) VALUES (?, ?, ?, ?)'
        )->execute([$idPanier, $idProduit, $idTaille, $quantite]);
    }

    // Met à jour date_maj du panier.
    $pdo->prepare('UPDATE panier SET date_maj = CURRENT_TIMESTAMP WHERE id_panier = ?')->execute([$idPanier]);
}

/** Retourne les lignes du panier. */
function getLignesPanier(int $idPanier): array
{
    $stmt = getPDO()->prepare('SELECT * FROM ligne_panier WHERE id_panier = ? ORDER BY date_ajout');
    $stmt->execute([$idPanier]);
    return $stmt->fetchAll();
}

/** Modifie la quantité d'une ligne (supprime la ligne si quantité <= 0). */
function modifierQuantite(int $idLignePanier, int $quantite): void
{
    $pdo = getPDO();

    if ($quantite <= 0) {
        supprimerLignePanier($idLignePanier);
        return;
    }

    $pdo->prepare('UPDATE ligne_panier SET quantite = ? WHERE id_ligne_panier = ?')
        ->execute([$quantite, $idLignePanier]);
}

/** Supprime une ligne du panier. */
function supprimerLignePanier(int $idLignePanier): void
{
    getPDO()->prepare('DELETE FROM ligne_panier WHERE id_ligne_panier = ?')->execute([$idLignePanier]);
}

/** Vide toutes les lignes d'un panier. */
function viderPanier(int $idPanier): void
{
    getPDO()->prepare('DELETE FROM ligne_panier WHERE id_panier = ?')->execute([$idPanier]);
}

/** Fusionne le panier de session dans celui de l'utilisateur après connexion. */
function fusionnerPaniers(string $sessionId, int $idUtilisateur): void
{
    $pdo = getPDO();

    $stmt = $pdo->prepare('SELECT id_panier FROM panier WHERE session_id = ? AND id_utilisateur IS NULL');
    $stmt->execute([$sessionId]);
    $idPanierSession = $stmt->fetchColumn();
    if (!$idPanierSession) {
        return;
    }

    $idPanierUser = getOrCreatePanier($idUtilisateur, null);

    foreach (getLignesPanier((int) $idPanierSession) as $l) {
        ajouterAuPanier(
            $idPanierUser,
            (int) $l['id_produit'],
            $l['id_taille'] !== null ? (int) $l['id_taille'] : null,
            (int) $l['quantite']
        );
    }

    // Les lignes du panier de session sont supprimées en cascade.
    $pdo->prepare('DELETE FROM panier WHERE id_panier = ?')->execute([$idPanierSession]);
}

/* ============================================================
 * COMMANDE
 * ============================================================ */

/**
 * Transforme le panier en commande (transaction).
 * ATTENTION : suppose l'existence d'une table `produit` avec les colonnes
 * id_produit et prix. Adapter le nom de la table/colonne si besoin
 * (elle n'est pas dans le dump).
 */
function creerCommande(int $idUtilisateur, int $idPanier, string $adresse, string $telephone): int
{
    $pdo = getPDO();

    // Lignes du panier avec le prix actuel de chaque produit.
    $stmt = $pdo->prepare(
        'SELECT lp.id_produit, lp.id_taille, lp.quantite, p.prix
         FROM ligne_panier lp
         JOIN produit p ON p.id_produit = lp.id_produit
         WHERE lp.id_panier = ?'
    );
    $stmt->execute([$idPanier]);
    $lignes = $stmt->fetchAll();

    if (!$lignes) {
        throw new RuntimeException('Le panier est vide.');
    }

    // Montant total de la commande.
    $total = 0;
    foreach ($lignes as $l) {
        $total += $l['prix'] * $l['quantite'];
    }

    try {
        $pdo->beginTransaction();

        // Création de la commande.
        $pdo->prepare(
            'INSERT INTO commande (id_utilisateur, montant_total, adresse_livraison, telephone)
             VALUES (?, ?, ?, ?)'
        )->execute([$idUtilisateur, $total, $adresse, $telephone]);
        $idCommande = (int) $pdo->lastInsertId();

        // Copie des lignes du panier dans la commande.
        $ins = $pdo->prepare(
            'INSERT INTO ligne_commande (id_commande, id_produit, id_taille, quantite, prix_unitaire)
             VALUES (?, ?, ?, ?, ?)'
        );
        foreach ($lignes as $l) {
            $ins->execute([$idCommande, $l['id_produit'], $l['id_taille'], $l['quantite'], $l['prix']]);
        }

        // Le panier est vidé une fois la commande enregistrée.
        viderPanier($idPanier);

        $pdo->commit();
        return $idCommande;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/** Retourne les commandes d'un utilisateur (la plus récente d'abord). */
function getCommandesUtilisateur(int $idUtilisateur): array
{
    $stmt = getPDO()->prepare('SELECT * FROM commande WHERE id_utilisateur = ? ORDER BY date_commande DESC');
    $stmt->execute([$idUtilisateur]);
    return $stmt->fetchAll();
}

/** Retourne les lignes d'une commande. */
function getLignesCommande(int $idCommande): array
{
    $stmt = getPDO()->prepare('SELECT * FROM ligne_commande WHERE id_commande = ?');
    $stmt->execute([$idCommande]);
    return $stmt->fetchAll();
}

/** Change le statut d'une commande. */
function changerStatutCommande(int $idCommande, string $statut): void
{
    getPDO()->prepare('UPDATE commande SET statut = ? WHERE id_commande = ?')->execute([$statut, $idCommande]);
}
