<?php
// index.php - Page d'accueil moderne
session_start();
?>
<?php include 'header.php'; ?>

<link rel="stylesheet" href="index.css">

<main>
    <section class="section-hero">
        <div class="conteneur-hero">
            <div class="contenu-hero">
                <h1 class="titre-hero">Des <span>Solutions Informatiques</span> Professionnelles</h1>
                <p class="sous-titre-hero">Découvrez notre gamme d'ordinateurs de marque pour tous vos besoins</p>
                <div class="boutons-hero">
                    <a href="produits.php" class="bouton bouton-primaire">Découvrir nos produits</a>
                    <a href="commande.php" class="bouton bouton-secondaire">Demander un devis</a>
                </div>
            </div>
            <div class="image-hero">
                <!-- Image du propriétaire avec cadre moderne -->
                <div class="proprietaire-container">
                    <div class="image-cadre">
                        <img src="images/proprietaire.png" alt="Jeancy Nkolé - Fondateur N'koléMJ-PC" class="image-proprietaire">
                        <div class="cadre-overlay"></div>
                        <div class="cadre-decoration"></div>
                    </div>
                    <div class="proprietaire-info">
                        <h3>Jeancy Matalatala Nkolé, Le Fondateur</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-caracteristiques">
        <div class="conteneur">
            <h2 class="titre-section">Pourquoi Nous Choisir ?</h2>
            <div class="grille-caracteristiques">
                <div class="carte-caracteristique">
                    <div class="icone-caracteristique">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h3>Produits de Marque</h3>
                    <p>HP, Dell, Lenovo, Apple et autres grandes marques</p>
                </div>
                <div class="carte-caracteristique">
                    <div class="icone-caracteristique">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Garantie Étendue</h3>
                    <p>Garantie constructeur + support technique inclus</p>
                </div>
                <div class="carte-caracteristique">
                    <div class="icone-caracteristique">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Livraison Rapide</h3>
                    <p>Expédition sous 24-48h sur toute la région</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>