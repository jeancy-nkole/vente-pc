<?php
// header.php - Header avec motif moderne pour le site N'koléMJ-PC
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N'koléMJ-PC - Ordinateurs Professionnels</title>
    <!-- Inclusion de Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Inclusion de la feuille de style principale -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page"> <!-- Conteneur principal de la page -->
        <header class="header">
            <!-- Motif de fond décoratif avec animations -->
            <div class="header-pattern">
                <div class="pattern-circle pattern-1"></div>
                <div class="pattern-circle pattern-2"></div>
                <div class="pattern-square pattern-3"></div>
                <div class="pattern-triangle pattern-4"></div>
            </div>
            
            <!-- Conteneur du header avec logo et navigation -->
            <div class="conteneur-header">
                <!-- Logo cliquable avec animation au survol -->
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <div class="logo-square"></div> <!-- Carré coloré -->
                        <div class="logo-circle"></div>  <!-- Cercle coloré -->
                        <div class="logo-dot"></div>     <!-- Point blanc -->
                    </div>
                    <span class="logo-text">N'<span>koléMJ</span>-PC</span> <!-- Texte avec partie colorée -->
                </a>
                
                <!-- Menu burger pour version mobile -->
                <div class="menu-burger" id="menu-burger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                
                <!-- Navigation principale -->
                <nav class="nav-principale" id="nav-principale">
                    <div class="nav-pattern"></div> <!-- Effet de fond sur la navigation -->
                    <ul class="liste-nav">
                        <!-- Lien Accueil - active si on est sur index.php -->
                        <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>
                            <i class="fas fa-home"></i>Accueil
                        </a></li>
                        
                        <!-- Lien Produits - active si on est sur produits.php -->
                        <li><a href="produits.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'produits.php') ? 'class="active"' : ''; ?>>
                            <i class="fas fa-laptop"></i>Nos Produits
                        </a></li>
                        
                        <!-- Lien Commander - active si on est sur commande.php -->
                        <li><a href="commande.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'commande.php') ? 'class="active"' : ''; ?>>
                            <i class="fas fa-shopping-cart"></i>Commander
                        </a></li>
                        
                        <!-- Lien À Propos - active si on est sur about.php -->
                        <li><a href="about.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'class="active"' : ''; ?>>
                            <i class="fas fa-info-circle"></i>A Propos
                        </a></li>
                        
                        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                            <!-- Lien Administration visible seulement si admin connecté -->
                            <li><a href="admin.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'admin.php') ? 'class="active"' : ''; ?>>
                                <i class="fas fa-cogs"></i>Administration
                            </a></li>
                            <!-- Lien Déconnexion -->
                            <li><a href="logout.php">
                                <i class="fas fa-sign-out-alt"></i>Deconnexion
                            </a></li>
                        <?php else: ?>
                            <!-- Lien Connexion visible si admin non connecté -->
                            <li><a href="login.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'class="active"' : ''; ?>>
                                <i class="fas fa-lock"></i>Connexion
                            </a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </header>