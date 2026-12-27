<?php


class DashboardController 
{
    public function index(): void 
    {
        // Connexion à la BDD
        $config = require __DIR__ . '/../../Config/Database.php';
        $database = new Database($config);
        $pdo = $database->getConnection();

        // Card 1 - Calcul du CA total
        // Requête SQL
        $stmtCA = $pdo->query("SELECT SUM(MONTANT_TOTAL) as total FROM commande");
        $caTotal = $stmtCA->fetch()['total'] ?? 0;

        // Card 2 - Commandes à traiter (Statut "En attente" ou "En cours")
        $stmtCmd = $pdo->query("SELECT COUNT(*) as nb FROM commande WHERE STATUT_COMMANDE IN ('En attente', 'En cours')");
        $nbCommandes = $stmtCmd->fetch()['nb'] ?? 0;

        // Card 3 - Panier Moyen
        $stmtPanier = $pdo->query("SELECT AVG(MONTANT_TOTAL) as moyenne FROM commande");
        $panierMoyen = $stmtPanier->fetch()['moyenne'] ?? 0;

        // Card 4 - Nombre total de clients
        $stmtClients = $pdo->query("SELECT COUNT(*) as nb FROM client");
        $nbClients = $stmtClients->fetch()['nb'] ?? 0;

        // Card 5 - Alertes Stock (Produits actifs = stock < 12)
        $stmtStock = $pdo->query("SELECT NOM_PRODUIT, STOCK FROM produit WHERE STOCK < 12 AND EST_ACTIF = 1 ORDER BY STOCK ASC");
        $alertesStock = $stmtStock->fetchAll();

        // Card 6 - 5 dernières commandes (SQL Join -> pour Nom du client)
        $stmtDernieres = $pdo->query("
            SELECT c.ID_COMMANDE, cl.NOM_CLIENT, cl.PRENOM_CLIENT, c.MONTANT_TOTAL, c.STATUT_COMMANDE 
            FROM commande c 
            JOIN client cl ON c.ID_CLIENT = cl.ID_CLIENT 
            ORDER BY c.ID_COMMANDE DESC 
            LIMIT 5
        ");
        $dernieresCommandes = $stmtDernieres->fetchAll();

        // Card 7 - Top 5 produits les + vendus
        $stmtTop = $pdo->query("
            SELECT p.NOM_PRODUIT, COALESCE(SUM(c.QUANTITE_COMMANDEE), 0) AS total_ventes
            FROM produit p
            JOIN contenir c ON p.ID_PRODUIT = c.ID_PRODUIT
            WHERE p.EST_ACTIF = 1
            GROUP BY p.ID_PRODUIT, p.NOM_PRODUIT
            ORDER BY total_ventes DESC
            LIMIT 5
        ");
        $topProduits = $stmtTop->fetchAll();



        // Card 8 - Évolution du CA/mois (pour Graphique Chart.js)

        // Requête MySQL = toutes les commandes/mois (ex: "2026-12") + additionner montant total.
        $stmtCaMois = $pdo->query("
            SELECT DATE_FORMAT(DATE_COMMANDE, '%Y-%m') AS mois,
            SUM(MONTANT_TOTAL) AS total_ca
            FROM commande
            WHERE DATE_COMMANDE IS NOT NULL
            GROUP BY DATE_FORMAT(DATE_COMMANDE, '%Y-%m')
            ORDER BY mois ASC
        ");
        $caParMois = $stmtCaMois->fetchAll();

        // Préparation des tableaux pour Chart.js (étiquettes en français + montants)
        $nomsMois = [
            '01' => 'Jan', '02' => 'Fév', '03' => 'Mar', '04' => 'Avr',
            '05' => 'Mai', '06' => 'Juin', '07' => 'Juil', '08' => 'Août',
            '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Déc'
        ];

        // Créer les deux tableaux vides attendus par Chart.js
        $caLabels = [];
        $caValeurs = [];

        // Pour chaque mois en BDD -> remplit les deux tableaux en parallèle
        foreach ($caParMois as $ligne) {
            // explode('-', '2026-12') découpe la chaîne en 2 variables : $annee = '2026' et $moisNum = '12'
            [$annee, $moisNum] = explode('-', $ligne['mois']);

            // Transforme '2026-12' en 'Déc 2026'
            $caLabels[]  = ($nomsMois[$moisNum] ?? $moisNum) . ' ' . $annee;

            // Convertit montant -> nombre décimal arrondi à 2 chiffres (ex: 1240.50)
            $caValeurs[] = round((float)$ligne['total_ca'], 2);
        }


        
        //  Envoie toutes les données dynamiques (ci-dessus) -> Views/Dashboard/Accueil.php
        View::render('Dashboard/Accueil', [
            'caTotal'            => $caTotal,
            'nbCommandes'        => $nbCommandes,
            'panierMoyen'        => $panierMoyen,
            'nbClients'          => $nbClients,
            'alertesStock'       => $alertesStock,
            'dernieresCommandes' => $dernieresCommandes,
            'topProduits'        => $topProduits,
            'caLabels'           => $caLabels,
            'caValeurs'          => $caValeurs
        ]);
    }
}