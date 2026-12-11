<?php
// login.php - Page de connexion moderne pour l'administration N'koléMJ-PC
// Ce fichier gère l'authentification des administrateurs

session_start(); // Démarrage de la session pour gérer l'état de connexion

$erreur = ''; // Variable pour stocker les messages d'erreur

// Vérification si l'administrateur est déjà connecté
// Si oui, redirection immédiate vers le panneau d'administration
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php"); // Redirection HTTP
    exit; // Arrêt du script pour empêcher l'exécution du reste du code
}

// Inclusion du fichier de configuration de la base de données
require_once 'ConfigConnex.php';

// Traitement du formulaire de connexion lorsque la méthode est POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage des données du formulaire pour prévenir les attaques XSS
    $nom_utilisateur = htmlspecialchars($_POST['nom_utilisateur']);
    $mot_de_passe = $_POST['mot_de_passe']; // Pas de htmlspecialchars pour le mot de passe
    
    // Vérification des identifiants dans la base de données
    try {
        // Préparation de la requête SQL avec un paramètre pour éviter les injections SQL
        $stmt = $conn->prepare("SELECT * FROM administrateurs WHERE nom_utilisateur = ?");
        $stmt->execute([$nom_utilisateur]); // Exécution avec le nom d'utilisateur
        $admin = $stmt->fetch(PDO::FETCH_ASSOC); // Récupération du résultat
        
        // Vérification si l'utilisateur existe et si le mot de passe correspond
        if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
            // Connexion réussie - création des variables de session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['nom_utilisateur'];
            $_SESSION['admin_id'] = $admin['id'];
            
            // Redirection vers le panneau d'administration
            header("Location: admin.php");
            exit;
        } else {
            // Identifiants incorrects
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } catch (PDOException $e) {
        // Erreur de base de données
        $erreur = "Erreur de connexion : " . $e->getMessage();
    }
}
?>
<?php include 'header.php'; // Inclusion de l'en-tête ?>

<!-- Lien vers la feuille de style spécifique à la connexion -->
<link rel="stylesheet" href="login.css">

<main>
    <section class="section-connexion">
        <div class="conteneur-connexion">
            <!-- En-tête de la section connexion avec logo -->
            <div class="connexion-header">
                <!-- Logo personnalisé avec formes géométriques -->
                <div class="logo-connexion">
                    <div class="logo-square"></div> <!-- Carré coloré -->
                    <div class="logo-circle"></div>  <!-- Cercle coloré -->
                </div>
                <h1 class="titre-connexion">Connexion Admin</h1>
                <p class="sous-titre-connexion">Accédez au panneau d'administration</p>
            </div>
            
            <!-- Affichage des messages d'erreur -->
            <?php if (!empty($erreur)): ?>
                <div class="message erreur">
                    <i class="fas fa-exclamation-triangle"></i> <!-- Icône d'avertissement -->
                    <?php echo $erreur; ?>
                </div>
            <?php endif; ?>
            
            <!-- Formulaire de connexion -->
            <form action="login.php" method="post" class="formulaire-connexion">
                <!-- Champ nom d'utilisateur -->
                <div class="groupe-formulaire">
                    <label for="nom_utilisateur" class="label-formulaire">
                        <i class="fas fa-user"></i> Nom d'utilisateur <!-- Icône utilisateur -->
                    </label>
                    <input type="text" id="nom_utilisateur" name="nom_utilisateur" class="input-formulaire" required>
                    <!-- required rend le champ obligatoire -->
                </div>
                
                <!-- Champ mot de passe -->
                <div class="groupe-formulaire">
                    <label for="mot_de_passe" class="label-formulaire">
                        <i class="fas fa-lock"></i> Mot de passe <!-- Icône cadenas -->
                    </label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" class="input-formulaire" required>
                </div>
                
                <!-- Bouton de soumission -->
                <button type="submit" class="bouton bouton-primaire large">
                    <i class="fas fa-sign-in-alt"></i> Se connecter <!-- Icône connexion -->
                </button>
            </form>
        </div>
    </section>
</main>

<?php include 'footer.php'; // Inclusion du pied de page ?>