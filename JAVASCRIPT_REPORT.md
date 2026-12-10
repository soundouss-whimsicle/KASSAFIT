# Rapport JavaScript KASSAFIT

## Résumé des vérifications

J'ai lu les cinq fichiers JavaScript présents : `catalogue.js`, `fiche-produit.js`, `panier.js`, `connexion.js` et `inscription.js`. Le site n'a pas de fichier JavaScript séparé pour le menu ou les promotions. Les liens de navigation sont des liens HTML classiques, et le champ promotion existe dans la réponse PHP mais n'est pas affiché par le catalogue actuel.

## Fichiers et fonctions

### `catalogue.js`

- `chargerProduits()` appelle `produits.php`, lit le JSON et prépare les données utilisées par la page.
- `creerCarteProduit(produit)` construit une carte avec l'image, le nom, le prix, la catégorie, la description, le stock et le lien vers la fiche.
- `afficherProduitsDansSection(section, produits, messageVide)` remplace les cartes d'une section ou affiche un message.
- `normaliserTexteRecherche(texte)` met les mots en minuscules, retire les accents et nettoie les espaces.
- `categoriePourSection(categorie)` reconnaît les variantes de noms de catégories.
- `produitCorrespondAuTerme(produit, terme)` cherche dans le nom, la description, la catégorie et les couleurs.
- L'événement `DOMContentLoaded` affiche les produits, applique les filtres, gère les recherches et actualise maintenant le compteur du panier des pages catalogue.

### `fiche-produit.js`

Charge les produits puis affiche la fiche correspondant au paramètre `id` de l'URL. Crée les choix de couleur et taille, met à jour le stock, contrôle la quantité et ajoute le produit choisi au panier enregistré dans `localStorage`. Les boutons plus/moins et le zoom de l'image sont aussi gérés ici.

### `panier.js`

Lit `panier` dans `localStorage`, crée une ligne par article, met à jour le compteur, modifie les quantités, retire les articles et calcule les sous-totaux ainsi que la livraison (35 DH sous 500 DH, gratuite à partir de 500 DH).

### `connexion.js`

`estEmailValide(email)` vérifie le format général de l'adresse. `verifierFormulaire()` refuse un email ou mot de passe vide et vérifie l'email avant l'envoi à `connexion.php`.

### `inscription.js`

`estVide(valeur)` repère les champs vides. `estEmailValide(email)` vérifie le format. `verifierFormulaire()` contrôle les champs requis, l'email, les 8 caractères minimum, la confirmation du mot de passe et l'acceptation des conditions avant l'envoi à `inscription.php`.

## Problèmes trouvés et corrections

- Les pages de catalogue et la fiche produit chargeaient également `produits-test.js`, qui n'existe pas dans le projet. J'ai retiré ces références pour éviter les erreurs de chargement inutiles ; les pages utilisent déjà `catalogue.js` et `produits.php`.
- Le compteur du panier n'apparaissait pas dans l'en-tête d'accueil et des pages de catégorie. J'ai ajouté le badge HTML correspondant et son actualisation depuis `localStorage` dans `catalogue.js`.
- Le commentaire d'en-tête de `connexion.js` décrivait un ancien formulaire d'inscription. Le code réel valide bien le formulaire de connexion. Le commentaire est donc trompeur, mais je n'ai pas modifié une fonction qui marche.
- La recherche sur l'accueil et les catégories est déjà déclenchée en saisissant du texte, en soumettant avec Entrée ou en cliquant sur l'icône. Effacer le texte réaffiche la sélection par défaut. La recherche inclut la couleur. Aucun changement n'était nécessaire.
- Les filtres de catégorie, prix et taille ainsi que la remise à zéro sont déjà reliés. Les couleurs et tailles de la fiche dépendent du stock reçu de PHP.
- Le panier contient couleur et taille dans les données enregistrées, mais la page panier ne les affiche pas. Ce changement d'affichage n'était pas requis pour réparer une fonction existante.

## Communication entre JavaScript, HTML et PHP

Le HTML fournit les éléments et leurs identifiants, tels que `formRecherche`, `optionsTaille`, `listeProduits` ou `badgePanier`. Les scripts les trouvent avec les sélecteurs DOM et réagissent aux événements `input`, `click`, `change` et `submit`.

`catalogue.js` et `fiche-produit.js` utilisent `fetch("produits.php")`. PHP lit la base de données et renvoie les produits au format JSON. JavaScript construit les cartes et la fiche avec ces données. Les formulaires de connexion et d'inscription envoient leurs champs nommés à `connexion.php` et `inscription.php` après validation JavaScript. `localStorage` conserve le panier dans le navigateur entre les pages.

## Comment tester manuellement

Utilisez le projet via Apache/PHP (par exemple XAMPP) afin que `produits.php` puisse accéder à la base de données. Ouvrir les fichiers HTML directement peut empêcher l'appel à PHP de fonctionner.

1. **Catalogue et recherche :** ouvrir `Acceuil.html`, vérifier les cartes et images, chercher un mot du nom, une catégorie, une description ou une couleur. Tester Entrée, l'icône de recherche, puis effacer le champ.
2. **Catégories et filtres :** ouvrir `sets.html`, `tops.html` et `bottoms.html`. Tester catégorie, prix minimum/maximum, tailles, puis « Réinitialiser les filtres ».
3. **Fiche produit :** cliquer « Voir le produit », choisir couleur et taille disponibles, tester + et -, puis ajouter au panier. Vérifier que les variantes sans stock ne sont pas sélectionnables.
4. **Panier :** ouvrir `panier.html`, modifier la quantité, supprimer un article et vérifier le compteur, les totaux et la livraison sous/au-dessus de 500 DH.
5. **Connexion :** essayer un champ vide, un email incorrect, puis une adresse valide. Le traitement final doit ensuite être vérifié par PHP.
6. **Inscription :** essayer champs vides, email incorrect, mot de passe trop court, confirmation différente et conditions non acceptées, puis une saisie valide.
7. **Navigation :** cliquer les liens Accueil, Sets, Tops, Bottoms, compte et panier.

## Limites des essais effectués ici

L'analyse statique et `git diff --check` ont été effectués. Le contrôle automatique de syntaxe avec `node --check` n'a pas pu être exécuté, car Node.js n'est pas installé dans cet environnement. Je n'ai pas pu confirmer les résultats dans un navigateur connecté à la base de données ; utilisez les étapes manuelles ci-dessus pour cette vérification en conditions réelles.
