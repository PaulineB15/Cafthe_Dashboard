<?php
// App/Controllers/CommandeController.php

class CommandeController
{
    private const STATUTS_AUTORISES = [
        'En attente',
        'En cours',
        'En préparation',
        'Expédiée',
        'Livrée'
    ];

    private function getRepository(): CommandeRepository
    {
        $config = require __DIR__ . '/../../Config/Database.php';
        $pdo = (new Database($config))->getConnection();
        return new CommandeRepository($pdo);
    }

    // Liste des commandes avec filtres (GET /commandes)
    public function index(): void
    {
        $recherche = trim($_GET['q'] ?? '');
        $statut = trim($_GET['statut'] ?? '');

        if ($statut !== '' && !in_array($statut, self::STATUTS_AUTORISES, true)) {
            $statut = '';
        }

        $repo = $this->getRepository();

        View::render('Commande/ListeCommandes', [
            'commandes'        => $repo->findAll($recherche, $statut),
            'recherche'        => $recherche,
            'statutSelectionne'=> $statut,
            'statutsAutorises' => self::STATUTS_AUTORISES
        ]);
    }

    // Détail complet d'une commande (GET /commandes/details?id=X)
    public function details(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $repo = $this->getRepository();
        $commande = $repo->findById($id);

        if (!$commande) {
            header('Location: /Cafthe_Dashboard/Public/commandes');
            exit;
        }

        View::render('Commande/DetailsCommande', [
            'commande'         => $commande,
            'produits'         => $repo->findProduitsByCommande($id),
            'livraison'        => $repo->findLivraisonByCommande($id),
            'statutsAutorises' => self::STATUTS_AUTORISES,
            'messageSucces'    => null,
            'messageErreur'    => null
        ]);
    }

    // Mise à jour du statut d'une commande (POST /commandes/statut?id=X)
    public function updateStatut(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Cafthe_Dashboard/Public/commandes');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        $nouveauStatut = trim($_POST['statut'] ?? '');
        $repo = $this->getRepository();
        $commande = $repo->findById($id);

        if (!$commande || $commande->estEnMagasin()) {
            header('Location: /Cafthe_Dashboard/Public/commandes');
            exit;
        }

        if (!in_array($nouveauStatut, self::STATUTS_AUTORISES, true)) {
            View::render('Commande/DetailsCommande', [
                'commande'         => $commande,
                'produits'         => $repo->findProduitsByCommande($id),
                'livraison'        => $repo->findLivraisonByCommande($id),
                'statutsAutorises' => self::STATUTS_AUTORISES,
                'messageSucces'    => null,
                'messageErreur'    => 'Statut sélectionné invalide.'
            ]);
            return;
        }

        $repo->updateStatut($id, $nouveauStatut);
        $commandeMiseAJour = $repo->findById($id);

        View::render('Commande/DetailsCommande', [
            'commande'         => $commandeMiseAJour,
            'produits'         => $repo->findProduitsByCommande($id),
            'livraison'        => $repo->findLivraisonByCommande($id),
            'statutsAutorises' => self::STATUTS_AUTORISES,
            'messageSucces'    => 'Le statut de la commande a bien été mis à jour.',
            'messageErreur'    => null
        ]);
    }
}