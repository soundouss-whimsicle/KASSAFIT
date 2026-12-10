<?php
/**
 * ============================================================
 * Fichier : admin.php
 * Rôle    : liste des produits (avec stock total) pour l'administration.
 * Utilise : verif_admin.php, config.php, header_admin.php, footer_admin.php
 * Liens   : ajouter_produit.php, modifier_produit.php, supprimer_produit.php
 * ============================================================
 */

// --- Sécurité et configuration --------------------------------
// require : contrôle l'accès avant le HTML de la page.
require __DIR__ . '/verif_admin.php';
require_once __DIR__ . '/config.php';

// --- En-tête de page ------------------------------------------
$titrePageAdmin = 'Gestion des produits';
include __DIR__ . '/header_admin.php';

// --- Données --------------------------------------------------
// Requête sans variable (cours) : liste les produits et additionne tous leurs stocks.
$req = $bdd->query(
    'SELECT p.id_produit, p.nom_produit, c.nom_categorie, p.prix,
            COALESCE(SUM(tp.quantite_stock), 0) AS stock_total
     FROM produit AS p
     INNER JOIN categorie AS c ON p.id_categorie = c.id_categorie
     LEFT JOIN taille_produit AS tp ON p.id_produit = tp.id_produit
     GROUP BY p.id_produit, p.nom_produit, c.nom_categorie, p.prix
     ORDER BY p.id_produit'
);
?>
<!-- Bouton d'ajout -->
<p><a class="boutonAdmin" href="ajouter_produit.php">Ajouter un produit</a></p>

<!-- Tableau des produits -->
<table class="tableAdmin">
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock total</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php while ($produit = $req->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td><?= htmlspecialchars((string) $produit['id_produit'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($produit['nom_produit'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($produit['nom_categorie'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $produit['prix'], ENT_QUOTES, 'UTF-8') ?> DH</td>
                <td><?= htmlspecialchars((string) $produit['stock_total'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="modifier_produit.php?id=<?= urlencode((string) $produit['id_produit']) ?>">Modifier</a>
                    <!-- Formulaire POST : la suppression ne se fait pas par un simple lien. -->
                    <form method="post" action="supprimer_produit.php" onsubmit="return confirm('Supprimer ce produit ?')">
                        <input type="hidden" name="id" value="<?= (int) $produit['id_produit'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php
// --- Fin de page ----------------------------------------------
// closeCursor() (cours) : libère le résultat de la liste.
$req->closeCursor();
include __DIR__ . '/footer_admin.php';
