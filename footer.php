<?php
// footer.php - Footer avec motif élaboré pour le site N'koléMJ-PC
// Ce fichier contient la structure du pied de page qui sera inclus sur toutes les pages
?>
        <!-- Début du footer avec classe pour le style -->
        <footer class="footer">
            <!-- Motif de fond décoratif avec animations -->
            <div class="footer-pattern">
                <div class="footer-wave"></div> <!-- Vague décorative en haut du footer -->
                <div class="pattern-circuit"></div> <!-- Motif circuit imprimé -->
            </div>
            
            <!-- Conteneur principal du footer organisé en grille -->
            <div class="conteneur-footer">
                <!-- Section navigation rapide -->
                <div class="section-footer">
                    <h3>Navigation Rapide</h3> <!-- Titre de la section -->
                    <ul class="liste-footer">
                        <!-- Lien vers la page d'accueil -->
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                        <!-- Lien vers la page des produits -->
                        <li><a href="produits.php"><i class="fas fa-chevron-right"></i> Nos Produits</a></li>
                        <!-- Lien vers la page de commande -->
                        <li><a href="commande.php"><i class="fas fa-chevron-right"></i> Commander</a></li>
                        <!-- Lien vers la page à propos -->
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> A Propos</a></li>
                        <!-- Lien vers l'espace d'administration -->
                        <li><a href="login.php"><i class="fas fa-chevron-right"></i> Espace Admin</a></li>
                    </ul>
                </div>
                
                <!-- Section informations de contact -->
                <div class="section-footer">
                    <h3>Nous Contacter</h3>
                    <div class="contact-info">
                        <!-- Item d'adresse -->
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i> <!-- Icône de localisation -->
                            <div>
                                <strong>Adresse</strong> <!-- Titre en gras -->
                                <p>Grand-marche, Avenue Basondé<br>N°: 29, C/Lukemi, Q/Wenze</p> <!-- Adresse sur deux lignes -->
                            </div>
                        </div>
                        <!-- Item de téléphone -->
                        <div class="contact-item">
                            <i class="fas fa-phone"></i> <!-- Icône de téléphone -->
                            <div>
                                <strong>Telephone</strong>
                                <p>+243 815 513 964</p> <!-- Numéro de téléphone -->
                            </div>
                        </div>
                        <!-- Item d'email -->
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i> <!-- Icône d'enveloppe -->
                            <div>
                                <strong>Email</strong>
                                <p>jmatalatalankole@gmail.com</p> <!-- Adresse email -->
                            </div>
                        </div>
                        <!-- Item des horaires -->
                        <div class="contact-item">
                            <i class="fas fa-clock"></i> <!-- Icône d'horloge -->
                            <div>
                                <strong>Horaires</strong>
                                <p>Lun-Ven: 8h-17h<br>Sam: 08h-14h</p> <!-- Horaires sur deux lignes -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Section services et certifications -->
                <div class="section-footer">
                    <h3>Services</h3>
                    <ul class="liste-footer">
                        <!-- Liste des services avec icônes de validation -->
                        <li><a><i class="fas fa-check-circle"></i> Vente d'ordinateurs</a></li>
                        <li><a><i class="fas fa-check-circle"></i> Livraison express</a></li>
                        <li><a><i class="fas fa-check-circle"></i> Garantie etendue</a></li>
                        <li><a><i class="fas fa-check-circle"></i> Configuration sur mesure</a></li>
                    </ul>
                    
                    <!-- Badges de certifications et garanties -->
                    <div class="footer-certifications">
                        <!-- Badge de garantie -->
                        <div class="certification">
                            <i class="fas fa-shield-alt"></i> <!-- Icône de bouclier -->
                            <span>Garantie 2 ans</span> <!-- Texte de la garantie -->
                        </div>
                        <!-- Badge de livraison -->
                        <div class="certification">
                            <i class="fas fa-truck-fast"></i> <!-- Icône de camion rapide -->
                            <span>Livraison 48h</span> <!-- Texte de la livraison -->
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section bas du footer (copyright) -->
            <div class="footer-bottom">
                <div class="conteneur-footer">
                    <div class="footer-copyright">
                        <!-- Notice de copyright -->
                        <p>&copy; 2025 N'koléMJ-PC. Tous droits reserves.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div> <!-- Fermeture de la div.page ouverte dans header.php -->

    <!-- Inclusion du script JavaScript pour le header -->
    <script src="header.js"></script>

</body>
</html>