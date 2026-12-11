<?php
// admin.php - Page d'administration simplifiée
// Ce fichier gère l'interface d'administration pour voir les commandes et gérer les administrateurs

session_start(); // Démarrage de la session pour accéder aux variables de session

// Vérification de la connexion administrateur
// Si l'admin n'est pas connecté, redirection vers la page de connexion
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php"); // Redirection HTTP vers la page de login
    exit; // Arrêt du script pour empêcher l'exécution du reste du code
}

// Inclusion du fichier de configuration de la base de données
require_once 'ConfigConnex.php';
// require_once inclut le fichier une seule fois et génère une erreur fatale si absent

// Récupération des commandes depuis la base de données
try {
    // Requête SQL pour récupérer toutes les commandes triées par date décroissante
    $stmt = $conn->query("SELECT * FROM commandes ORDER BY reg_date DESC");
    // ORDER BY reg_date DESC trie du plus récent au plus ancien
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC); // Récupération sous forme de tableau associatif
    // fetchAll() retourne toutes les lignes du résultat
    
    // Récupération des administrateurs
    $stmt_admins = $conn->query("SELECT * FROM administrateurs ORDER BY date_creation DESC");
    $administrateurs = $stmt_admins->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = "Erreur de connexion : " . $e->getMessage(); // Gestion des erreurs PDO
}

// Gestion de la suppression d'une commande via paramètre GET
if (isset($_GET['supprimer_commande'])) {
    $id = (int)$_GET['supprimer_commande']; // Conversion en entier pour sécurité
    // (int) convertit la valeur en entier pour prévenir les injections SQL
    
    try {
        // Préparation et exécution de la requête de suppression
        $stmt = $conn->prepare("DELETE FROM commandes WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: admin.php?supprime=1"); // Redirection avec paramètre de succès
        exit;
    } catch (PDOException $e) {
        $erreur = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Gestion de l'ajout d'un administrateur via formulaire POST
if (isset($_POST['ajouter_admin'])) {
    // Nettoyage des données d'entrée avec htmlspecialchars pour prévenir XSS
    $nom_utilisateur = htmlspecialchars($_POST['nouveau_nom_utilisateur']);
    $mot_de_passe = $_POST['nouveau_mot_de_passe'];
    $email = htmlspecialchars($_POST['nouvel_email']);
    
    // Vérification que les champs obligatoires sont remplis
    if (!empty($nom_utilisateur) && !empty($mot_de_passe)) {
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT); // Hashage sécurisé du mot de passe
        
        try {
            // Insertion du nouvel administrateur
            $stmt = $conn->prepare("INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email) VALUES (?, ?, ?)");
            $stmt->execute([$nom_utilisateur, $mot_de_passe_hash, $email]);
            header("Location: admin.php?admin_ajoute=1"); // Redirection avec confirmation
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    } else {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    }
}

// Gestion de la suppression d'un administrateur
if (isset($_GET['supprimer_admin'])) {
    $id = (int)$_GET['supprimer_admin'];
    
    // Empêcher la suppression de son propre compte
    if ($id != $_SESSION['admin_id']) {
        try {
            $stmt = $conn->prepare("DELETE FROM administrateurs WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: admin.php?admin_supprime=1");
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la suppression : " . $e->getMessage();
        }
    } else {
        $erreur = "Vous ne pouvez pas supprimer votre propre compte.";
    }
}
?>
<?php include 'header.php'; // Inclusion de l'en-tête du site ?>

<!-- Lien vers la feuille de style spécifique à l'administration -->
<link rel="stylesheet" href="admin.css">

<main>
    <section class="section-admin">
        <div class="conteneur">
            <!-- En-tête du panneau d'administration -->
            <div class="admin-header">
                <h1 class="titre-principal">Panneau d'Administration</h1>
                <p class="sous-titre">Gelez les commandes et les administrateurs</p>
            </div>
            
            <!-- Messages de confirmation des actions -->
            <?php if (isset($_GET['supprime'])): ?>
                <!-- Message de succès pour suppression de commande -->
                <div class="message succes" style="font-size: 1.2rem; font-weight: 800; color: #c98751f3; border-radius: 9px; text-align: center; background: #1e434781; margin: 1.5rem; padding: 5px;">✅ Commande supprimee avec succes.</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['admin_ajoute'])): ?>
                <!-- Message de succès pour ajout d'administrateur -->
                <div class="message succes" style="font-size: 1.2rem; font-weight: 800; color: #00bcd1ff; border-radius: 9px; text-align: center; background: #1f12699c; margin: 1.5rem; padding: 5px;">✅ Administrateur ajoute avec succes.</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['admin_supprime'])): ?>
                <!-- Message de succès pour suppression d'administrateur -->
                <div class="message succes" style="font-size: 1.2rem; font-weight: 800; color: #3a00a7ff; border-radius: 9px; text-align: center; background: #9de73c91; margin: 1.5rem; padding: 5px;">✅ Administrateur supprime avec succes.</div>
            <?php endif; ?>
            
            <!-- Affichage des erreurs -->
            <?php if (isset($erreur)): ?>
                <!-- Message d'erreur stylisé -->
                <div class="message erreur"  style="font-size: 1.2rem; font-weight: 800; color: #fffd7aff; border-radius: 9px; text-align: center; background: #e27070ad; margin: 1.5rem;">❌ <?php echo $erreur; ?></div>
            <?php endif; ?>
            
            <!-- Section des statistiques -->
            <div class="admin-stats">
                <!-- Carte statistique : Commandes totales -->
                <div class="stat-card-admin">
                    <div class="stat-icon">📦</div> <!-- Icône de colis -->
                    <div class="stat-info">
                        <div class="stat-number"><?php echo count($commandes); // Nombre total de commandes ?></div>
                        <div class="stat-label">Commandes totales</div>
                    </div>
                </div>
                <!-- Carte statistique : Nombre d'administrateurs -->
                <div class="stat-card-admin">
                    <div class="stat-icon">👥</div> <!-- Icône de personnes -->
                    <div class="stat-info">
                        <div class="stat-number"><?php echo count($administrateurs); // Nombre d'administrateurs ?></div>
                        <div class="stat-label">Administrateurs</div>
                    </div>
                </div>
                <!-- Carte statistique : Date du jour -->
                <div class="stat-card-admin">
                    <div class="stat-icon">📅</div> <!-- Icône de calendrier -->
                    <div class="stat-info">
                        <div class="stat-number"><?php echo date('d/m/Y'); // Date du jour au format français ?></div>
                        <div class="stat-label">Date du jour</div>
                    </div>
                </div>
            </div>
            
            <!-- Section des commandes récentes -->
            <div class="section-admin-cartes">
                <div class="section-header">
                    <h2 class="titre-section-admin">Commandes Recentes</h2>
                    <span class="badge-count"><?php echo count($commandes); // Badge avec le nombre de commandes ?></span>
                </div>
                
                <?php if (count($commandes) > 0): // Vérification s'il y a des commandes ?>
                    <div class="table-container">
                        <table class="table-commandes">
                            <thead>
                                <tr>
                                    <!-- En-têtes du tableau -->
                                    <th>Nom</th>
                                    <th>Produit</th>
                                    <th>Telephone</th>
                                    <th>Ville</th>
                                    <th>Date Livraison</th>
                                    <th>Date Commande</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($commandes as $commande): // Boucle sur chaque commande ?>
                                    <tr>
                                        <td>
                                            <!-- Nom et email du client -->
                                            <strong><?php echo htmlspecialchars($commande['nom']); // Affichage sécurisé ?></strong>
                                            <br><small><?php echo htmlspecialchars($commande['email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($commande['produit']); ?></td>
                                        <td><?php echo htmlspecialchars($commande['telephone']); ?></td>
                                        <td><?php echo htmlspecialchars($commande['ville']); ?></td>
                                        <!-- Formatage des dates au format français -->
                                        <td><?php echo date('d/m/Y', strtotime($commande['date_livraison'])); // Formatage date ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($commande['reg_date'])); ?></td>
                                        <td>
                                            <div class="actions-boutons">
                                                <!-- Bouton pour voir les détails -->
                                                <button class="btn-info" onclick="afficherDetails(<?php echo htmlspecialchars(json_encode($commande)); // Passage des données en JSON ?>)">
                                                    <i class="fas fa-eye"></i> <!-- Icône œil -->
                                                </button>
                                                <!-- Lien de suppression avec confirmation JavaScript -->
                                                <a href="admin.php?supprimer_commande=<?php echo $commande['id']; ?>" 
                                                   class="btn-danger"
                                                   onclick="return confirm('Etes-vous sûr de vouloir supprimer cette commande?')">
                                                    <!-- confirm() affiche une boîte de dialogue de confirmation -->
                                                    <i class="fas fa-trash"></i> <!-- Icône poubelle -->
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: // Message si aucune commande ?>
                    <div class="aucune-donnee">
                        <div class="aucune-icon">📭</div> <!-- Icône de boîte vide -->
                        <h3>Aucune commande pour le moment</h3>
                        <p>Les commandes passees par les clients apparaitront ici.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Section de gestion des administrateurs -->
            <div class="section-admin-cartes">
                <div class="section-header">
                    <h2 class="titre-section-admin">Gestion des Administrateurs</h2>
                </div>
                
                <!-- Formulaire d'ajout d'administrateur -->
                <div class="formulaire-ajout-admin">
                    <h3>Ajouter un Administrateur</h3>
                    <form action="admin.php" method="post" class="form-grid">
                        <!-- Champ nom d'utilisateur -->
                        <div class="groupe-formulaire">
                            <label for="nouveau_nom_utilisateur" class="label-formulaire">Nom d'utilisateur</label>
                            <input type="text" id="nouveau_nom_utilisateur" name="nouveau_nom_utilisateur" class="input-formulaire" required>
                            <!-- required rend le champ obligatoire -->
                        </div>
                        
                        <!-- Champ mot de passe -->
                        <div class="groupe-formulaire">
                            <label for="nouveau_mot_de_passe" class="label-formulaire">Mot de passe</label>
                            <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" class="input-formulaire" required>
                        </div>
                        
                        <!-- Champ email -->
                        <div class="groupe-formulaire">
                            <label for="nouvel_email" class="label-formulaire">Email</label>
                            <input type="email" id="nouvel_email" name="nouvel_email" class="input-formulaire">
                            <!-- type="email" valide le format d'email -->
                        </div>
                        
                        <!-- Bouton de soumission -->
                        <div class="groupe-formulaire">
                            <button type="submit" name="ajouter_admin" class="bouton bouton-primaire">
                                <i class="fas fa-plus"></i> Ajouter l'administrateur
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Liste des administrateurs existants -->
                <div class="liste-administrateurs">
                    <h3>Administrateurs existants</h3>
                    <div class="grille-administrateurs">
                        <?php foreach ($administrateurs as $admin): ?>
                            <div class="carte-admin">
                                <div class="admin-header">
                                    <h4 class="nom-admin"><?php echo htmlspecialchars($admin['nom_utilisateur']); ?></h4>
                                    <?php if ($admin['id'] == $_SESSION['admin_id']): // Indication si c'est l'admin connecté ?>
                                        <span class="badge-vous">Vous</span>
                                    <?php endif; ?>
                                </div>
                                <div class="admin-info">
                                    <!-- Affichage de l'email -->
                                    <p><i class="fas fa-envelope"></i> <?php echo !empty($admin['email']) ? htmlspecialchars($admin['email']) : 'Non renseigne'; ?></p>
                                    <!-- Opérateur ternaire pour gérer les emails vides -->
                                    <!-- Affichage de la date de création -->
                                    <p><i class="fas fa-calendar"></i> Cree le <?php echo date('d/m/Y', strtotime($admin['date_creation'])); ?></p>
                                </div>
                                <div class="admin-actions">
                                    <?php if ($admin['id'] != $_SESSION['admin_id']): // Empêcher la suppression de soi-même ?>
                                        <!-- Lien de suppression avec confirmation -->
                                        <a href="admin.php?supprimer_admin=<?php echo $admin['id']; ?>" 
                                           class="bouton bouton-danger"
                                           onclick="return confirm('Etes-vous sûr de vouloir supprimer cet administrateur?')">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </a>
                                    <?php else: ?>
                                        <!-- Indication pour le compte actuel -->
                                        <span class="bouton bouton-desactive">Compte actuel</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal pour afficher les détails d'une commande -->
<div id="modal-details" class="modal">
    <div class="modal-contenu">
        <div class="modal-header">
            <h3>Details de la Commande</h3>
            <span class="modal-fermer">&times;</span> <!-- Bouton de fermeture (X) -->
        </div>
        <div class="modal-body" id="modal-body">
            <!-- Les détails seront injectés ici par JavaScript -->
        </div>
    </div>
</div>

<script>
    // Fonction pour afficher les détails d'une commande dans le modal
    function afficherDetails(commande) {
        const modalBody = document.getElementById('modal-body');
        
        // Construction du HTML des détails avec les données de la commande
        modalBody.innerHTML = `
            <div class="details-grid">
                <div class="detail-item">
                    <label>Nom complet:</label>
                    <span>${commande.nom}</span>
                </div>
                <div class="detail-item">
                    <label>Email:</label>
                    <span>${commande.email}</span>
                </div>
                <div class="detail-item">
                    <label>Telephone:</label>
                    <span>${commande.telephone}</span>
                </div>
                <div class="detail-item">
                    <label>Adresse:</label>
                    <span>${commande.adresse}</span>
                </div>
                <div class="detail-item">
                    <label>Ville:</label>
                    <span>${commande.ville}</span>
                </div>
                <div class="detail-item">
                    <label>Produit:</label>
                    <span>${commande.produit}</span>
                </div>
                <div class="detail-item">
                    <label>Date de livraison souhaitee:</label>
                    <span>${new Date(commande.date_livraison).toLocaleDateString('fr-FR')}</span>
                    <!-- Formatage de la date au format français -->
                </div>
                <div class="detail-item">
                    <label>Mode de paiement:</label>
                    <span>${commande.mode_paiement}</span>
                </div>
                ${commande.commentaires ? ` <!-- Affichage conditionnel des commentaires -->
                <div class="detail-item full-width">
                    <label>Commentaires:</label>
                    <span>${commande.commentaires}</span>
                </div>
                ` : ''}
                <div class="detail-item">
                    <label>Date de la commande:</label>
                    <span>${new Date(commande.reg_date).toLocaleDateString('fr-FR')} a ${new Date(commande.reg_date).toLocaleTimeString('fr-FR')}</span>
                    <!-- Affichage date et heure de la commande -->
                </div>
            </div>
        `;
        
        // Affichage du modal
        document.getElementById('modal-details').style.display = 'block';
    }

    // Gestion de la fermeture du modal via le bouton X
    document.querySelector('.modal-fermer').addEventListener('click', function() {
        document.getElementById('modal-details').style.display = 'none';
    });

    // Fermeture du modal en cliquant à l'extérieur
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('modal-details');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
</script>

<?php include 'footer.php'; // Inclusion du pied de page ?>