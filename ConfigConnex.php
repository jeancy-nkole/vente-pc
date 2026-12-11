<?php
// ConfigConnex.php - Configuration de la connexion à la base de données N'koléMJ-PC
// Ce fichier établit la connexion à la base de données et crée les tables si elles n'existent pas

// Définition des paramètres de connexion à la base de données MySQL
// $host = 'sql305.infinityfree.com';        // Serveur de base de données (local dans ce cas)
// $dbname = 'if0_40229548_nkolemj_pc_bd';   // Nom de la base de données
// $username = 'if0_40229548';         // Nom d'utilisateur MySQL (par défaut: root)
// $password = 'z9igoiLVFH';             // Mot de passe MySQL (vide par défaut sur WAMP/MAMP)


$host = 'localhost';        // Serveur de base de données (local dans ce cas)
$dbname = 'nkolemj_pc_bd';  // Nom de la base de données
$username = 'root';         // Nom d'utilisateur MySQL (par défaut: root)
$password = '';             // Mot de passe MySQL (vide par défaut sur WAMP/MAMP)

// Bloc try-catch pour gérer les erreurs de connexion
try {
    // Création d'une nouvelle instance PDO (PHP Data Objects) pour la connexion
    // PDO fournit une interface uniforme pour accéder aux bases de données
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configuration des attributs PDO pour une meilleure gestion des erreurs
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Active le mode exception pour que PDO lance des exceptions en cas d'erreur
    
    // Mode de récupération par défaut: tableau associatif
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Les résultats seront retournés sous forme de tableaux associatifs
    
} catch(PDOException $e) {
    // En cas d'échec de connexion, arrêt du script avec message d'erreur
    die("Erreur de connexion à la base de données : " . $e->getMessage());
    // die() arrête l'exécution du script et affiche le message d'erreur
}

// Création automatique des tables si elles n'existent pas
try {
    // Table 'commandes' pour stocker les commandes des clients
    $conn->exec("
        CREATE TABLE IF NOT EXISTS commandes (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,      -- ID unique auto-incrémenté
            nom VARCHAR(100) NOT NULL,                          -- Nom du client
            email VARCHAR(100) NOT NULL,                        -- Email du client
            telephone VARCHAR(20) NOT NULL,                     -- Téléphone du client
            adresse TEXT NOT NULL,                              -- Adresse de livraison
            ville VARCHAR(50) NOT NULL,                         -- Ville de livraison
            date_livraison DATE NOT NULL,                       -- Date souhaitée de livraison
            mode_paiement VARCHAR(50) NOT NULL,                 -- Mode de paiement choisi
            produit VARCHAR(100) NOT NULL,                      -- Produit commandé
            commentaires TEXT,                                  -- Commentaires optionnels
            reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP       -- Date/heure d'enregistrement automatique
        )
    ");
    // exec() exécute une requête SQL qui ne retourne pas de résultats
    
    // Table 'administrateurs' pour gérer les accès admin
    $conn->exec("
        CREATE TABLE IF NOT EXISTS administrateurs (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,      -- ID unique auto-incrémenté
            nom_utilisateur VARCHAR(50) UNIQUE NOT NULL,        -- Nom d'utilisateur unique
            mot_de_passe VARCHAR(255) NOT NULL,                 -- Mot de passe hashé
            email VARCHAR(100),                                 -- Email optionnel
            date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Date de création du compte
        )
    ");
    
    // Vérification si des administrateurs existent déjà dans la base
    $stmt = $conn->query("SELECT COUNT(*) as count FROM administrateurs");
    // query() exécute une requête SQL et retourne un jeu de résultats
    $result = $stmt->fetch();
    // fetch() récupère la première ligne du résultat sous forme de tableau associatif
    
    // Si aucun administrateur n'existe, création d'un admin par défaut
    if ($result['count'] == 0) {
        // Hashage sécurisé du mot de passe par défaut
        $mot_de_passe_hash = password_hash('admin123', PASSWORD_DEFAULT);
        // password_hash() crée un hash sécurisé du mot de passe
        
        // Préparation et exécution de la requête d'insertion
        $stmt = $conn->prepare("INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email) VALUES (?, ?, ?)");
        // prepare() prépare une requête SQL pour l'exécution
        $stmt->execute(['admin', $mot_de_passe_hash, 'jmatalatalankole@gmail.com']);
        // execute() exécute la requête préparée avec les valeurs fournies
    }
    
} catch(PDOException $e) {
    // En cas d'erreur lors de la création des tables
    die("Erreur lors de la création des tables : " . $e->getMessage());
}
?>