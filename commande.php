<?php
// commande.php - Formulaire de commande modernise avec modal de confirmation
// Ce fichier gère le processus de commande avec formulaire en plusieurs étapes

session_start(); // Démarrage de la session pour pouvoir utiliser les variables de session

// Inclure le fichier de configuration de la base de données
require_once 'ConfigConnex.php';

// Initialisation des variables
$message_commande = ''; // Variable pour stocker les messages de succès ou d'erreur
$commande_data = []; // Variable pour stocker les données de la commande à afficher dans le modal

// Traitement du formulaire lorsque la méthode est POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des données reçues du formulaire avec htmlspecialchars pour éviter les failles XSS
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $adresse = htmlspecialchars($_POST['adresse']);
    $ville = htmlspecialchars($_POST['ville']);
    $date_livraison = htmlspecialchars($_POST['date_livraison']);
    $mode_paiement = htmlspecialchars($_POST['mode_paiement']);
    $produit = htmlspecialchars($_POST['produit']);
    $commentaires = htmlspecialchars($_POST['commentaires']);
    
    // Validation des champs obligatoires
    if (!empty($nom) && !empty($email) && !empty($telephone) && !empty($adresse) && 
        !empty($ville) && !empty($date_livraison) && !empty($mode_paiement) && !empty($produit)) {
        
        try {
            // Préparation de la requête d'insertion dans la table commandes
            $stmt = $conn->prepare("INSERT INTO commandes (nom, email, telephone, adresse, ville, date_livraison, mode_paiement, produit, commentaires) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            // Exécution de la requête avec les valeurs des champs
            if ($stmt->execute([$nom, $email, $telephone, $adresse, $ville, $date_livraison, $mode_paiement, $produit, $commentaires])) {
                // Stocker les données pour les afficher dans le modal de confirmation
                $commande_data = [
                    'nom' => $nom,
                    'email' => $email,
                    'telephone' => $telephone,
                    'adresse' => $adresse,
                    'ville' => $ville,
                    'date_livraison' => $date_livraison,
                    'mode_paiement' => $mode_paiement,
                    'produit' => $produit,
                    'commentaires' => $commentaires
                ];
                
                // Définir le message à "success" pour afficher le modal
                $message_commande = "success";
            }
        } catch (PDOException $e) {
            // En cas d'erreur, stocker le message d'erreur
            $message_commande = "Erreur lors de l'enregistrement de la commande : " . $e->getMessage();
        }
    } else {
        $message_commande = "Veuillez remplir tous les champs obligatoires.";
    }
}

// Récupérer le produit sélectionné depuis l'URL s'il existe (lorsqu'on vient de la page produits)
$produit_selectionne = isset($_GET['produit']) ? htmlspecialchars($_GET['produit']) : '';
?>
<?php include 'header.php'; ?>

<link rel="stylesheet" href="commande.css">

<main>
    <section class="section-commande">
        <div class="conteneur">
            <!-- En-tête de la section commande -->
            <div class="commande-header">
                <h1 class="titre-principal">Passer Votre Commande</h1>
                <p class="sous-titre">Remplissez le formulaire ci-dessous pour reserver votre ordinateur</p>
            </div>
            
            <!-- Affichage des messages d'erreur -->
            <?php if ($message_commande && $message_commande !== "success"): ?>
                <div class="message-alert erreur">
                    <div class="alert-icon">❌</div>
                    <div class="alert-content">
                        <h4>Erreur</h4>
                        <p><?php echo $message_commande; ?></p>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Conteneur du formulaire de commande -->
            <div class="formulaire-commande-container">
                <!-- Barre de progression pour les étapes du formulaire -->
                <div class="commande-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progress-fill"></div>
                    </div>
                    <div class="progress-steps">
                        <div class="progress-step active" data-step="1">
                            <div class="step-number">1</div>
                            <div class="step-label">Informations</div>
                        </div>
                        <div class="progress-step" data-step="2">
                            <div class="step-number">2</div>
                            <div class="step-label">Livraison</div>
                        </div>
                        <div class="progress-step" data-step="3">
                            <div class="step-number">3</div>
                            <div class="step-label">Paiement</div>
                        </div>
                    </div>
                </div>
                
                <!-- Formulaire de commande avec étapes -->
                <form action="commande.php" method="POST" class="formulaire-commande" id="form-commande">
                    <div class="contenu-formulaire">
                        <!-- Étape 1: Informations personnelles -->
                        <div class="etape-contenu active" id="etape-1">
                            <div class="etape-header">
                                <div class="etape-icon">👤</div>
                                <h3>Informations Personnelles</h3>
                            </div>
                            
                            <div class="form-grid">
                                <div class="groupe-formulaire full-width">
                                    <label for="nom" class="label-formulaire">
                                        <i class="fas fa-user"></i> Nom complet 
                                    </label>
                                    <input type="text" id="nom" name="nom" class="input-formulaire" required 
                                           placeholder="Votre nom complet">
                                </div>
                                
                                <div class="groupe-formulaire">
                                    <label for="email" class="label-formulaire">
                                        <i class="fas fa-envelope"></i> Email 
                                    </label>
                                    <input type="email" id="email" name="email" class="input-formulaire" required 
                                           placeholder="votre@email.com">
                                </div>
                                
                                <div class="groupe-formulaire">
                                    <label for="telephone" class="label-formulaire">
                                        <i class="fas fa-phone"></i> Telephone 
                                    </label>
                                    <input type="tel" id="telephone" name="telephone" class="input-formulaire" required 
                                           placeholder="+243 XX XXX XXXX">
                                </div>
                                
                                <div class="groupe-formulaire full-width">
                                    <label for="produit" class="label-formulaire">
                                        <i class="fas fa-laptop"></i> Produit souhaite 
                                    </label>
                                    <select id="produit" name="produit" class="select-formulaire" required>
                                        <option value="">Selectionnez un produit</option>
                                        <?php
                                        // Liste des produits avec leurs prix
                                        $produits = [
                                            "HP Pavilion 15" => 899,
                                            "HP Omen 17" => 1599,
                                            "HP EliteBook 840" => 1299,
                                            "HP Envy x360" => 1099,
                                            "HP Victus 16" => 1199,
                                            "Lenovo ThinkPad X1" => 1499,
                                            "Lenovo Legion 5" => 1399,
                                            "Lenovo Yoga 9i" => 1299,
                                            "Lenovo IdeaPad 3" => 599,
                                            "Lenovo ThinkBook 14" => 899,
                                            "Dell XPS 13" => 1399,
                                            "Dell Alienware m15" => 1999,
                                            "Dell Latitude 7420" => 1199,
                                            "Dell Inspiron 15" => 799,
                                            "Dell G15 Gaming" => 1099,
                                            "MSI GE76 Raider" => 2299,
                                            "MSI Prestige 14" => 1499,
                                            "MSI Katana GF76" => 1299,
                                            "Acer Predator Helios" => 1699,
                                            "Acer Swift 3" => 699,
                                            "Toshiba Tecra A50" => 999,
                                            "Toshiba Portege X30" => 1399,
                                            "MacBook Pro 14\"" => 2199,
                                            "MacBook Air M2" => 1299,
                                            "MacBook Pro 16\"" => 2799
                                        ];
                                        
                                        // Génération des options du select
                                        foreach($produits as $nom => $prix) {
                                            $selected = ($produit_selectionne == $nom) ? 'selected' : '';
                                            echo "<option value='{$nom}' {$selected}>{$nom} - {$prix} Fc</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Étape 2: Livraison -->
                        <div class="etape-contenu" id="etape-2">
                            <div class="etape-header">
                                <div class="etape-icon">🚚</div>
                                <h3>Adresse de Livraison</h3>
                            </div>
                            
                            <div class="form-grid">
                                <div class="groupe-formulaire full-width">
                                    <label for="adresse" class="label-formulaire">
                                        <i class="fas fa-map-marker-alt"></i> Adresse complete 
                                    </label>
                                    <textarea id="adresse" name="adresse" class="textarea-formulaire" rows="3" required 
                                              placeholder="Votre adresse complete..."></textarea>
                                </div>
                                
                                <div class="groupe-formulaire">
                                    <label for="ville" class="label-formulaire">
                                        <i class="fas fa-city"></i> Ville 
                                    </label>
                                    <input type="text" id="ville" name="ville" class="input-formulaire" required 
                                           placeholder="Votre ville">
                                </div>
                                
                                <div class="groupe-formulaire">
                                    <label for="date_livraison" class="label-formulaire">
                                        <i class="fas fa-calendar-alt"></i> Date souhaitee 
                                    </label>
                                    <input type="date" id="date_livraison" name="date_livraison" class="input-formulaire" required 
                                           min="<?php echo date('Y-m-d'); // Date minimale: aujourd'hui ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Étape 3: Paiement -->
                        <div class="etape-contenu" id="etape-3">
                            <div class="etape-header">
                                <div class="etape-icon">💳</div>
                                <h3>Mode de Paiement</h3>
                            </div>
                            
                            <div class="form-grid">
                                <div class="groupe-formulaire full-width">
                                    <label for="mode_paiement" class="label-formulaire">
                                        <i class="fas fa-credit-card"></i> Mode de paiement 
                                    </label>
                                    <select id="mode_paiement" name="mode_paiement" class="select-formulaire" required>
                                        <option value="">Choisissez un mode de paiement</option>
                                        <option value="Carte bancaire">Carte bancaire</option>
                                        <option value="Virement">Virement bancaire</option>
                                        <option value="Especes">Especes a la livraison</option>
                                        <option value="Mobile Money">Mobile Money</option>
                                    </select>
                                </div>
                                
                                <div class="groupe-formulaire full-width">
                                    <label for="commentaires" class="label-formulaire">
                                        <i class="fas fa-comments"></i> Commentaires ou instructions
                                    </label>
                                    <textarea id="commentaires" name="commentaires" class="textarea-formulaire" rows="4" 
                                              placeholder="Preferences de livraison, informations supplementaires..."></textarea>
                                </div>
                            </div>
                            
                            <!-- Information importante sur les frais de livraison -->
                            <div class="info-important">
                                <div class="info-icon">💡</div>
                                <div class="info-content">
                                    <h4>Information importante</h4>
                                    <p>Les frais de livraison seront calcules en fonction de votre localisation et confirmes lors de notre prise de contact.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation entre les étapes -->
                    <div class="navigation-formulaire">
                        <button type="button" class="bouton bouton-secondaire" id="btn-precedent" style="display: none;">
                            <i class="fas fa-arrow-left"></i> Precedent
                        </button>
                        <button type="button" class="bouton bouton-primaire" id="btn-suivant">
                            Suivant <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="bouton bouton-success" id="btn-soumettre" style="display: none;">
                            <i class="fas fa-check"></i> Confirmer la commande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<!-- Modal de confirmation de commande -->
<div id="modal-confirmation" class="modal-confirmation">
    <div class="modal-contenu">
        <div class="modal-header">
            <div class="success-icon">🎉</div>
            <h2>Commande Confirmee !</h2>
            <p class="modal-sous-titre">Votre commande a ete enregistree avec succes</p>
        </div>
        
        <div class="modal-body">
            <!-- Résumé de la commande -->
            <div class="commande-resume">
                <div class="resume-item">
                    <div class="resume-label">Produit commande</div>
                    <div class="resume-value" id="modal-produit"></div>
                </div>
                <div class="resume-item">
                    <div class="resume-label">Nom du client</div>
                    <div class="resume-value" id="modal-nom"></div>
                </div>
                <div class="resume-item">
                    <div class="resume-label">Contact</div>
                    <div class="resume-value">
                        <div id="modal-email"></div>
                        <div id="modal-telephone"></div>
                    </div>
                </div>
                <div class="resume-item">
                    <div class="resume-label">Adresse de livraison</div>
                    <div class="resume-value">
                        <div id="modal-adresse"></div>
                        <div id="modal-ville"></div>
                    </div>
                </div>
                <div class="resume-item">
                    <div class="resume-label">Livraison prevue</div>
                    <div class="resume-value" id="modal-date-livraison"></div>
                </div>
                <div class="resume-item">
                    <div class="resume-label">Mode de paiement</div>
                    <div class="resume-value" id="modal-paiement"></div>
                </div>
                <div class="resume-item full-width" id="modal-commentaires-container" style="display: none;">
                    <div class="resume-label">Commentaires</div>
                    <div class="resume-value" id="modal-commentaires"></div>
                </div>
            </div>
            
            <!-- Informations supplémentaires -->
            <div class="modal-info">
                <div class="info-note">
                    <i class="fas fa-info-circle"></i>
                    <span>Nous vous contacterons dans les plus brefs delais pour finaliser votre commande.</span>
                </div>
                <div class="info-note">
                    <i class="fas fa-truck"></i>
                    <span>Les frais de livraison seront confirmes lors de notre prise de contact.</span>
                </div>
            </div>
        </div>
        
        <div class="modal-footer">
            <button class="bouton bouton-primaire" id="modal-fermer">
                <i class="fas fa-check"></i> Compris
            </button>
            <a href="produits.php" class="bouton bouton-secondaire">
                <i class="fas fa-shopping-bag"></i> Voir d'autres produits
            </a>
        </div>
    </div>
</div>

<script>
    // Gestion des étapes du formulaire
    let etapeActuelle = 1; // Étape actuelle, commence à 1
    const totalEtapes = 3; // Nombre total d'étapes

    // Fonction pour mettre à jour la navigation (barre de progression, boutons)
    function mettreAJourNavigation() {
        // Calcul du pourcentage de progression
        const progress = ((etapeActuelle - 1) / (totalEtapes - 1)) * 100;
        document.getElementById('progress-fill').style.width = progress + '%';
        
        // Mise à jour des étapes dans la barre de progression
        document.querySelectorAll('.progress-step').forEach((etape, index) => {
            if (index + 1 <= etapeActuelle) {
                etape.classList.add('active');
            } else {
                etape.classList.remove('active');
            }
        });

        // Affichage de l'étape actuelle
        document.querySelectorAll('.etape-contenu').forEach((contenu, index) => {
            contenu.classList.toggle('active', index + 1 === etapeActuelle);
        });

        // Gestion de l'affichage des boutons de navigation
        document.getElementById('btn-precedent').style.display = etapeActuelle > 1 ? 'flex' : 'none';
        document.getElementById('btn-suivant').style.display = etapeActuelle < totalEtapes ? 'flex' : 'none';
        document.getElementById('btn-soumettre').style.display = etapeActuelle === totalEtapes ? 'flex' : 'none';
    }

    // Fonction de validation d'une étape
    function validerEtape(etape) {
        // Récupérer tous les champs obligatoires de l'étape
        const inputs = document.querySelectorAll(`#etape-${etape} [required]`);
        let valide = true;
        
        // Vérifier chaque champ
        inputs.forEach(input => {
            if (!input.value.trim()) {
                valide = false;
                input.classList.add('error'); // Ajouter la classe error si champ vide
            } else {
                input.classList.remove('error');
            }
        });
        
        return valide;
    }

    // Événement sur le bouton "Suivant"
    document.getElementById('btn-suivant').addEventListener('click', function() {
        if (validerEtape(etapeActuelle)) {
            etapeActuelle++;
            mettreAJourNavigation();
        }
    });

    // Événement sur le bouton "Précédent"
    document.getElementById('btn-precedent').addEventListener('click', function() {
        if (etapeActuelle > 1) {
            etapeActuelle--;
            mettreAJourNavigation();
        }
    });

    // Si la commande a été enregistrée avec succès, afficher le modal
    <?php if ($message_commande === "success" && !empty($commande_data)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modal-confirmation');
        
        // Remplir le modal avec les données de la commande
        document.getElementById('modal-produit').textContent = '<?php echo $commande_data["produit"]; ?>';
        document.getElementById('modal-nom').textContent = '<?php echo $commande_data["nom"]; ?>';
        document.getElementById('modal-email').textContent = '<?php echo $commande_data["email"]; ?>';
        document.getElementById('modal-telephone').textContent = '<?php echo $commande_data["telephone"]; ?>';
        document.getElementById('modal-adresse').textContent = '<?php echo $commande_data["adresse"]; ?>';
        document.getElementById('modal-ville').textContent = '<?php echo $commande_data["ville"]; ?>';
        document.getElementById('modal-date-livraison').textContent = '<?php echo date('d/m/Y', strtotime($commande_data["date_livraison"])); ?>';
        document.getElementById('modal-paiement').textContent = '<?php echo $commande_data["mode_paiement"]; ?>';
        
        // Afficher les commentaires s'ils existent
        <?php if (!empty($commande_data["commentaires"])): ?>
            document.getElementById('modal-commentaires').textContent = '<?php echo $commande_data["commentaires"]; ?>';
            document.getElementById('modal-commentaires-container').style.display = 'flex';
        <?php endif; ?>
        
        // Afficher le modal et désactiver le défilement de la page
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });
    <?php endif; ?>

    // Fermeture du modal
    document.getElementById('modal-fermer').addEventListener('click', function() {
        const modal = document.getElementById('modal-confirmation');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Rétablir le défilement
    });

    // Fermeture du modal en cliquant à l'extérieur
    document.getElementById('modal-confirmation').addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // Initialisation de la navigation
    mettreAJourNavigation();

    // Gestion des effets de focus sur les champs du formulaire
    document.querySelectorAll('.input-formulaire, .select-formulaire, .textarea-formulaire').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
</script>

<?php include 'footer.php'; ?>