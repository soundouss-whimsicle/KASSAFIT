# Kassafit : conventions du code (équipe de 3)

## Structure
| Dossier / type | Rôle |
|---|---|
| `*.html` | Pages du site (boutique, panier, connexion, création de compte) |
| `style.css` | Styles de la boutique, du panier et de l'admin |
| `Authentification.css`, `Creation_de_compte.css` | Styles des pages de compte |
| `catalogue.js`, `fiche-produit.js`, `panier.js`, `connexion.js` | Scripts du navigateur |
| `config.php` | Session + connexion PDO (`$bdd`), utilisé presque partout |
| `produits.php` | API JSON des produits |
| `inscription.php`, `connexion.php`, `se_deconnecter.php` | Comptes et session |
| `admin.php`, `ajouter_produit.php`, `modifier_produit.php`, `supprimer_produit.php` | Administration des produits |
| `verif_admin.php`, `header_admin.php`, `footer_admin.php`, `categories_admin.php` | Éléments partagés de l'admin |
| `db.php`, `panier_commande.php` | Panier/commande en base (pas encore utilisés) |

## Conventions
- Chaque fichier commence par un bloc d'en-tête : fichier, rôle, dépendances.
- Les fichiers sont découpés en sections numérotées (`/* 1. ... */`).
- Commentaires en français, indentation de 4 espaces.
- Variables et fonctions en camelCase français (`produitSelectionne`, `chargerProduits`).
- PHP : guillemets simples, accolades toujours présentes, pas de `?>` final.
- `TODO (équipe)` : point à décider ensemble (ne change pas le comportement actuel).

## TODO (équipe) : points à traiter
1. `config.php` : nom de base `vetshop` ≠ `veteshop` (dump) ≠ `kassafit` (`db.php`).
2. `veteshop.sql` ne contient pas les tables utilisées par le code (`produit`, `categorie`, `couleur`, `couleur_produit`, `taille_produit`).
3. `$_SESSION['role']` n'est jamais défini : l'admin est inaccessible.
4. `Creation_de_compte.html` : la case « conditions » n'a pas de `name`.
5. `Authentification.html` charge `connexion.js`, qui valide le formulaire d'inscription.
6. `validation.js` (chargé par Creation_de_compte.html) est absent.
