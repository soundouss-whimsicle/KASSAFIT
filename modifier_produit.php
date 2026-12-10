<?php
/**
 * ============================================================
 * Fichier : modifier_produit.php
 * Rôle    : formulaire + traitement de modification d'un produit
 *           (infos du produit et stock par couleur et taille).
 * Utilise : verif_admin.php, config.php, categories_admin.php,
 *           header_admin.php, footer_admin.php
 * Reçoit  : ?id=<id_produit> dans l'URL.
 * ============================================================
 */

// --- Sécurité et configuration --------------------------------
// require : contrôle l'accès avant le HTML de la page.
require __DIR__ . '/verif_admin.php';
require_once __DIR__ . '/config.php';

// --- Identifiant du produit (URL) -----------------------------
$idProduit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($idProduit === false || $idProduit === null || $idProduit < 1) {
    header('Location: admin.php');
    exit;
}

// --- Chargement du produit ------------------------------------
// Requête préparée (cours) : charge le produit demandé par son identifiant.
$reqProduit = $bdd->prepare(
    'SELECT id_produit, nom_produit, description, prix, image, id_categorie
     FROM produit WHERE id_produit = ?'
);
$reqProduit->execute([$idProduit]);
$produit = $reqProduit->fetch(PDO::FETCH_ASSOC);
$reqProduit->closeCursor();

if (!$produit) {
    header('Location: admin.php');
    exit;
}

// --- Chargement des stocks ------------------------------------
// Requête préparée (cours) : charge les stocks existants par couleur et par taille.
$reqStocks = $bdd->prepare(
    'SELECT tp.id_couleur, co.nom_couleur, tp.taille, tp.quantite_stock
     FROM taille_produit AS tp
     INNER JOIN couleur AS co ON tp.id_couleur = co.id_couleur
     WHERE tp.id_produit = ?
     ORDER BY co.nom_couleur, tp.taille'
);
$reqStocks->execute([$idProduit]);
$stocks = [];
while ($ligne = $reqStocks->fetch(PDO::FETCH_ASSOC)) {
    $stocks[] = $ligne;
}
$reqStocks->closeCursor();

// --- Catégories -----------------------------------------------
// include : réutilise le chargement des catégories du formulaire d'ajout.
require __DIR__ . '/categories_admin.php';

// --- Traitement du formulaire (POST) --------------------------
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs.
    $nom           = trim($_POST['nom'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $prix          = trim($_POST['prix'] ?? '');
    $image         = trim($_POST['image'] ?? '');
    $idCategorie   = $_POST['id_categorie'] ?? '';
    $stocksEnvoyes = is_array($_POST['stock'] ?? null) ? $_POST['stock'] : [];

    // --- Validation PHP (cours) : contrôle les valeurs du formulaire ---
    if ($nom === '') {
        $erreur = 'Le nom du produit est obligatoire.';
    } elseif (!is_numeric($prix) || (float) $prix <= 0) {
        $erreur = 'Le prix doit être un nombre supérieur à 0.';
    } elseif (filter_var($idCategorie, FILTER_VALIDATE_INT) === false || (int) $idCategorie < 1) {
        $erreur = 'Choisissez une catégorie valide.';
    }

    // Contrôle chaque stock par couleur et taille déjà liés à ce produit.
    foreach ($stocks as $stockExistant) {
        $idCouleur = (string) $stockExistant['id_couleur'];
        $taille    = $stockExistant['taille'];
        $valeur    = $stocksEnvoyes[$idCouleur][$taille] ?? null;
        if (filter_var($valeur, FILTER_VALIDATE_INT) === false || (int) $valeur < 0) {
            $erreur = 'Chaque stock doit être un nombre entier supérieur ou égal à 0.';
            break;
        }
    }

    // --- Mise à jour en base --------------------------------
    if ($erreur === '') {
        try {
            // Requête préparée (cours) : confirme que la catégorie existe.
            $reqCategorie = $bdd->prepare('SELECT id_categorie FROM categorie WHERE id_categorie = ?');
            $reqCategorie->execute([(int) $idCategorie]);
            $categorieExiste = $reqCategorie->fetch(PDO::FETCH_ASSOC);
            $reqCategorie->closeCursor();

            if (!$categorieExiste) {
                $erreur = 'La catégorie choisie est invalide.';
            } else {
                // Requêtes préparées (cours) : met à jour le produit et ses stocks par variante.
                $reqUpdate = $bdd->prepare(
                    'UPDATE produit SET nom_produit = ?, description = ?, prix = ?, image = ?, id_categorie = ?
                     WHERE id_produit = ?'
                );
                $reqUpdate->execute([$nom, $description, (float) $prix, $image, (int) $idCategorie, $idProduit]);

                $reqUpdateStock = $bdd->prepare(
                    'UPDATE taille_produit SET quantite_stock = ?
                     WHERE id_produit = ? AND id_couleur = ? AND taille = ?'
                );
                foreach ($stocks as $stockExistant) {
                    $idCouleur = (string) $stockExistant['id_couleur'];
                    $taille    = $stockExistant['taille'];
                    $reqUpdateStock->execute([
                        (int) $stocksEnvoyes[$idCouleur][$taille],
                        $idProduit,
                        (int) $idCouleur,
                        $taille,
                    ]);
                }

                header('Location: admin.php');
                exit;
            }
        } catch (PDOException $e) {
            // Erreur générique : le détail SQL reste dans le journal du serveur.
            error_log('Erreur modification produit : ' . $e->getMessage());
            $erreur = 'Impossible de modifier le produit. Vérifiez les données et réessayez.';
        }
    }

    // Garde les valeurs saisies pour que l'administratrice puisse corriger une erreur.
    $produit['nom_produit']  = $nom;
    $produit['description']  = $description;
    $produit['prix']         = $prix;
    $produit['image']        = $image;
    $produit['id_categorie'] = $idCategorie;
    foreach ($stocks as &$stockLigne) {
        $idCouleur = (string) $stockLigne['id_couleur'];
        $stockLigne['quantite_stock'] = $stocksEnvoyes[$idCouleur][$stockLigne['taille']] ?? $stockLigne['quantite_stock'];
    }
    unset($stockLigne);
}

// --- En-tête de page ------------------------------------------
$titrePageAdmin = 'Modifier un produit';
include __DIR__ . '/header_admin.php';
?>
<?php if ($erreur !== '') { ?>
    <p class="messageErreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php } ?>

<!-- Formulaire de modification -->
<form class="formAdmin" method="post" action="modifier_produit.php?id=<?= (int) $idProduit ?>">
    <label>Nom <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom_produit'], ENT_QUOTES, 'UTF-8') ?>" required></label>
    <label>Description <textarea name="description"><?= htmlspecialchars($produit['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></label>
    <label>Prix <input type="number" name="prix" min="0.01" step="0.01" value="<?= htmlspecialchars((string) $produit['prix'], ENT_QUOTES, 'UTF-8') ?>" required></label>
    <label>Catégorie
        <select name="id_categorie" required>
            <?php foreach ($categories as $categorie) { ?>
                <option value="<?= (int) $categorie['id_categorie'] ?>" <?= (string) $produit['id_categorie'] === (string) $categorie['id_categorie'] ? 'selected' : '' ?>><?= htmlspecialchars($categorie['nom_categorie'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Image (chemin) <input type="text" name="image" value="<?= htmlspecialchars($produit['image'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="images/nom.png"></label>
    <fieldset>
        <legend>Stock par couleur et taille</legend>
        <?php foreach ($stocks as $stockLigne) { ?>
            <label><?= htmlspecialchars($stockLigne['nom_couleur'] . ' - ' . $stockLigne['taille'], ENT_QUOTES, 'UTF-8') ?>
                <input type="number" name="stock[<?= (int) $stockLigne['id_couleur'] ?>][<?= htmlspecialchars($stockLigne['taille'], ENT_QUOTES, 'UTF-8') ?>]" min="0" step="1" value="<?= htmlspecialchars((string) $stockLigne['quantite_stock'], ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
        <?php } ?>
    </fieldset>
    <button type="submit">Enregistrer les modifications</button>
</form>
<?php include __DIR__ . '/footer_admin.php';
