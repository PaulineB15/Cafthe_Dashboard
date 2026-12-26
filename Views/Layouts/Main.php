
<?php

// GABARIT/LAYOUT DU SITE (tout ce qui ne change jamais sur le Dashboard)

// Récupère l'URL actuelle pour savoir quelle page est active dans le menu
$currentUri = $_SERVER['REQUEST_URI'];
$isAccueil = ($currentUri === '/Cafthe_Dashboard/Public/' || $currentUri === '/Cafthe_Dashboard/Public/index.php');
$isStocks = (strpos($currentUri, '/produits') !== false);
$isProfil = (strpos($currentUri, '/profil') !== false);
$isUtilisateurs = (strpos($currentUri, '/utilisateurs') !== false);
$isClients = (strpos($currentUri, '/clients') !== false);
$isCommandes = (strpos($currentUri, '/commandes') !== false);
$isCaisse = (strpos($currentUri, '/caisse') !== false);

// Récupère les informations de l'employé connecté depuis la session
$employeConnecte = $_SESSION['employe'] ?? null;
$prenomEmploye = $employeConnecte['prenom'] ?? '';
$nomEmploye = $employeConnecte['nom'] ?? '';
$roleEmploye = $employeConnecte['role'] ?? 'Vendeur';
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Empêche les moteurs de recherche d'indexer le dashboard -->
    <meta name="robots" content="noindex, nofollow">
    <title>Dashboard CafThé</title>

    <!-- Ficher CSS + responsive + typo -->
    <link rel="stylesheet" href="/Cafthe_Dashboard/Public/Assets/Css/Style.css?v=2">
    <link rel="stylesheet" href="/Cafthe_Dashboard/Public/Assets/Css/responsive.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Script Js Menu burger -->
    <script src="/Cafthe_Dashboard/Public/Assets/Js/menu-burger.js" defer></script>
</head>
<body>
    
    <!-- Menu latéral Dashboard -->
    <aside class="sidebar">

        <!-- Menu burger (uniquement sur mobile) -->
        <button type="button" id="bouton-burger" class="bouton-burger" aria-label="Ouvrir le menu" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        
        <!-- En-tête Menu (Logo + Employé connecté + Rôle) -->
        <div class="logo-container">
            <a href="/Cafthe_Dashboard/Public/" aria-label="Retour à l'accueil du tableau de bord">
            <img src="/Cafthe_Dashboard/Public/Assets/Images/logo.webp" alt="Logo CafThé" class="logo-sidebar">
            </a>
            <?php if ($employeConnecte): ?>
                <p class="sidebar-employe">
                    <?= htmlspecialchars($prenomEmploye . ' ' . $nomEmploye) ?>
                </p>
            <?php endif; ?>
            <p class="sidebar-role">
                Espace <?= htmlspecialchars($roleEmploye) ?>
            </p>
        </div>


        <!-- Navigation principale -->
        <nav class="nav-menu" aria-label="Navigation principale">
            <ul>
                
                <!-- Accueil Dashboard -->
                <li>
                    <a href="/Cafthe_Dashboard/Public/"
                       class="nav-link <?= $isAccueil ? 'active' : '' ?>"
                       <?= $isAccueil ? 'aria-current="page"' : '' ?>>
                       <!-- alt="" + aria-hidden="true" : icône décorative ignorée par les lecteurs d'écran -->
                        <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Dashboard.svg" alt="" aria-hidden="true" class="nav-icone">
                        Tableau de bord
                    </a>
                </li>

                <!-- POS -->
                <li>
                    <a href="/Cafthe_Dashboard/Public/caisse"
                       class="nav-link <?= $isCaisse ? 'active' : '' ?>"
                       <?= $isCaisse ? 'aria-current="page"' : '' ?>>
                        <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Pos.svg" alt="" aria-hidden="true" class="nav-icone">
                Caisse (POS)
                    </a>
                </li>

                <!-- Commandes -->
                <li>
                    <a href="/Cafthe_Dashboard/Public/commandes"
                       class="nav-link <?= $isCommandes ? 'active' : '' ?>"
                       <?= $isCommandes ? 'aria-current="page"' : '' ?>>
                        <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Commande.svg" alt="" aria-hidden="true" class="nav-icone">
                        Commandes
                    </a>
                </li>

                <!-- Stocks -->
                <li>
                    <a href="/Cafthe_Dashboard/Public/produits"
                       class="nav-link <?= $isStocks ? 'active' : '' ?>"
                       <?= $isStocks ? 'aria-current="page"' : '' ?>>
                        <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Stock.svg" alt="" aria-hidden="true" class="nav-icone">
                Stocks
                    </a>
                </li>

                <!-- Clients -->
                <li>
                    <a href="/Cafthe_Dashboard/Public/clients"
                       class="nav-link <?= $isClients ? 'active' : '' ?>"
                       <?= $isClients ? 'aria-current="page"' : '' ?>>
                        <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Clients.svg" alt="" aria-hidden="true" class="nav-icone">
                Clients
                    </a>
                </li>

                <!-- Utilisateurs (Réservé à l'Administrateur) -->
                <?php if ($roleEmploye === 'Administrateur'): ?>
                <li>
                    <a href="/Cafthe_Dashboard/Public/utilisateurs"
                       class="nav-link <?= $isUtilisateurs ? 'active' : '' ?>"
                       <?= $isUtilisateurs ? 'aria-current="page"' : '' ?>>
                        <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Utilisateurs.svg" alt="" aria-hidden="true" class="nav-icone">
                Utilisateurs
                    </a>
                </li>
                <?php endif; ?>

            </ul>
        </nav>

        <!-- Menu bas (Profil & Déconnexion) -->
        <div class="sidebar-bas">
            
            <a href="/Cafthe_Dashboard/Public/profil"
               class="nav-link <?= $isProfil ? 'active' : '' ?>"
               <?= $isProfil ? 'aria-current="page"' : '' ?>>
                <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Profil.svg" alt="" aria-hidden="true" class="nav-icone">
                Mon Profil
            </a>

            <a href="/Cafthe_Dashboard/Public/logout" class="logout-link">
                <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Exit.svg" alt="" aria-hidden="true" class="nav-icone">
                Déconnexion
            </a>
        </div>

    </aside>

    <!-- Affiche le contenu principal de la variable $content (Accueil, Stock, ListesCommandes, ListesClient, Caisse) -->
    <main class="main-content">
        <?= $content ?> 
    </main>

</body>
</html>