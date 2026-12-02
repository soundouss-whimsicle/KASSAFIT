<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acceuil</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div>Livraison gratuite dès 500 DH d'achat !</div>
        <header>
            <a href="Acceuil.html"><img src="logo.png" alt="logo de la marque" width="100" height="auto"></a>
            <!-- class avatar ajusté a droite de la barre de navigation -->
            <a href="Authentification.html"><img src="avatar-utilisateur.png" alt="avatar de l'utilisateur" width="24" height="24" class="avatar"></a>
            <a href="panier.html"><img src="avatar-panier.png" alt="avatar du panier" width="24" height="24" class="avatar"></a>
        </header>

        <nav>
            <p>Menu</p>
            <ul>
                <li><a href="Acceuil.html">Accueil</a></li>
                <li>Catégories</li>
                <li><a href="sets.html">Sets</a></li>
                <li><a href="tops.html">Tops</a></li>
                <li><a href="bottoms.html">Bottoms</a></li>
            </ul>
        </nav>

        <form >
            <input type="text" placeholder="Rechercher">
            <a href="#"><img src="avatar-recherche.png" alt="avatar de recherche" width="24" height="24"></a>
        </form>
        

        <section>
            <!-- les images sont à changer  -->
            <img src="image-presentation.png" alt="image de présentation">
            <h1>Bienvenue sur notre site</h1>
            <p>Découvrez nos produits et offres spéciales.</p>
        </section>

        <section>
            <h2>Nouveau ensembles</h2>
            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=101">Voir le produit</a>
            </article>

            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=102">Voir le produit</a>
            </article>

            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=103">Voir le produit</a>
            </article>
        </section>

        <section>
            <h2>Nouveaux hauts</h2>
            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=101">Voir le produit</a>
            </article>

            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=102">Voir le produit</a>
            </article>

            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=103">Voir le produit</a>
            </article>
        </section>

        <section>
            <h2>Nouveaux bas</h2>
            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=201">Voir le produit</a>
            </article>

            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=202">Voir le produit</a>
            </article>

            <article>
                <img src="image-presentation.png" alt="">
                <h3>produit1</h3>
                <p>Prix : xxx DH</p>
                <p>Disponibilité : en stock</p>
                <a href="fiche-produit.html?id=203">Voir le produit</a>
            </article>
        </section>
        <footer>
            <a href="Acceuil.html">Aide</a>
            <p>Trouvez nous sur:</p>
            <a href="#"><img src="instagram.png" alt="avatar d'Instagram" width="24" height="24"></a>
            <a href="#"><img src="facebook.png" alt="avatar de Facebook" width="24" height="24"></a>
            <a href="#"><img src="tiktok.png" alt="avatar de TikTok" width="24" height="24"></a>
            <p>&copy; 2024 Nom de la marque. Tous droits réservés.</p>
        </footer>
    </body>
</html>
