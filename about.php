<?php
// about.php - Page À Propos modernisée avec design attrayant
// Session_start() doit être la première instruction pour gérer les sessions PHP
session_start(); // Démarre la session pour maintenir l'état de connexion entre les pages
?>
<?php include 'header.php'; // Inclut le fichier d'en-tête pour une structure cohérente ?>

<!-- Lien vers la feuille de style spécifique à la page À propos -->
<link rel="stylesheet" href="about.css">

<main>
    <section class="section-about">

        <!-- Conteneur principal pour les sections de contenu -->
        <div class="conteneur">
            <!-- Section Notre Histoire -->
            <div class="about-section">
                <div class="section-header">
                    <h2>Notre Histoire</h2> <!-- Titre de section -->
                    <div class="section-divider"></div> <!-- Ligne décorative sous le titre -->
                </div>
                <div class="histoire-content">
                    <!-- Partie texte de l'histoire -->
                    <div class="histoire-text">
                        <!-- Premier paragraphe avec mise en évidence du nom -->
                        <p>Née en 2020 d'une passion pour la technologie et d'une vision claire, <strong>N'koléMJ-PC</strong> s'est rapidement imposée comme le leader incontournable de la vente d'ordinateurs de marque en République Démocratique du Congo.</p>
                        <!-- Deuxième paragraphe sur la mission -->
                        <p>Notre mission est simple mais ambitieuse : démocratiser l'accès à des solutions informatiques performantes, adaptées aux besoins spécifiques de chaque client, qu'il s'agisse d'un professionnel, d'un étudiant ou d'un passionné de technologie.</p>
                        <!-- Troisième paragraphe sur l'expansion -->
                        <p>Depuis notre local à Kikwit, nous avons étendu notre rayon d'action à toute la région, bâtissant une réputation solide basée sur l'excellence, la transparence et un service client exceptionnel.</p>
                    </div>
                    <!-- Partie visuelle avec cartes chronologiques -->
                    <div class="histoire-visuel">
                        <!-- Carte pour l'année 2023 -->
                        <div class="visuel-card">
                            <div class="visuel-annee">2023</div> <!-- Année en évidence -->
                            <div class="visuel-titre">Naissance d'une Vision</div> <!-- Titre de l'événement -->
                            <p>Lancement avec une détermination sans faille et une passion pour l'excellence</p> <!-- Description -->
                        </div>
                        <!-- Carte pour l'année 2025 -->
                        <div class="visuel-card">
                            <div class="visuel-annee">2025</div>
                            <div class="visuel-titre">Expansion Remarquable</div>
                            <p>Plus de 1000 clients satisfaits et une présence renforcée dans la région</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Notre Équipe -->
            <div class="about-section equipe-section">
                <div class="section-header">
                    <h2>L'Équipe Derrière N'koléMJ-PC</h2>
                    <div class="section-divider"></div>
                </div>
                <div class="equipe-content">
                    <div class="equipe-presentation">
                        <!-- Description de l'équipe -->
                        <p>Une équipe de <strong>passionnés d'informatique</strong> dévoués à votre satisfaction. Dirigée par <strong>Jeancy Nkolé</strong>, notre équipe allie expertise technique avérée et sens aigu du service client pour vous accompagner dans tous vos projets informatiques.</p>
                        <p>Chaque membre de notre équipe partage la même vision : vous offrir une expérience d'achat exceptionnelle et un support technique de premier ordre.</p>
                        
                        <!-- Qualités de l'équipe avec icônes -->
                        <div class="equipe-qualites">
                            <!-- Première qualité -->
                            <div class="qualite-item">
                                <i class="fas fa-graduation-cap"></i> <!-- Icône Font Awesome -->
                                <span>Expertise Certifiée</span> <!-- Texte de la qualité -->
                            </div>
                            <!-- Deuxième qualité -->
                            <div class="qualite-item">
                                <i class="fas fa-handshake"></i>
                                <span>Approche Personnalisée</span>
                            </div>
                            <!-- Troisième qualité -->
                            <div class="qualite-item">
                                <i class="fas fa-bolt"></i>
                                <span>Réactivité Immédiate</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Nos Valeurs -->
            <div class="about-section valeurs-section">
                <div class="section-header">
                    <h2>Nos Valeurs Fondamentales</h2>
                    <div class="section-divider"></div>
                </div>
                <!-- Grille des valeurs avec cartes -->
                <div class="valeurs-grid">
                    <!-- Première valeur : Confiance & Transparence -->
                    <div class="valeur-card">
                        <div class="valeur-icon">🤝</div> <!-- Émoji comme icône -->
                        <h3>Confiance & Transparence</h3> <!-- Nom de la valeur -->
                        <p>Nous bâtissons des relations durables basées sur l'honnêteté, la transparence et la fiabilité. Chaque interaction est l'occasion de renforcer votre confiance en notre expertise.</p> <!-- Description -->
                    </div>
                    <!-- Deuxième valeur : Innovation & Excellence -->
                    <div class="valeur-card">
                        <div class="valeur-icon">💡</div>
                        <h3>Innovation & Excellence</h3>
                        <p>Nous restons à la pointe des dernières technologies et tendances pour vous offrir des solutions modernes, performantes et adaptées aux défis de demain.</p>
                    </div>
                    <!-- Troisième valeur : Efficacité & Rapidité -->
                    <div class="valeur-card">
                        <div class="valeur-icon">🚀</div>
                        <h3>Efficacité & Rapidité</h3>
                        <p>Nous valorisons votre temps. Nos solutions sont rapides, adaptées à vos besoins, avec des délais de livraison optimisés et un support réactif pour une expérience fluide.</p>
                        <p>L'excellence n'est pas un objectif mais une norme. Chaque client bénéficie d'un service de qualité supérieure, avec un suivi personnalisé et une attention méticuleuse aux détails.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; // Inclut le pied de page pour fermer la structure HTML ?>