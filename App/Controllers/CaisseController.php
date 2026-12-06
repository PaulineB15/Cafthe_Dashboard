<?php
// App/Controllers/CaisseController.php

class CaisseController
{
    private const MODES_PAIEMENT_AUTORISES = ['CB', 'Espèces', 'Chèque'];
    private const POIDS_AUTORISES = [0.25, 0.50, 0.75, 1.00];

    private function getConnection(): PDO
    {
        $config = require __DIR__ . '/../../Config/Database.php';
        return (new Database($config))->getConnection();
    }

    private function afficherCaisse(?string $messageSucces = null, ?string $messageErreur = null, ?int $derniereCommandeId = null): void
    {
        $pdo = $this->getConnection();
        $caisseRepo = new CaisseRepository($pdo);
        $clientRepo = new ClientRepository($pdo);

        View::render('Caisse/Caisse', [
            'clients'                => $clientRepo->findAll(),
            'produits'               => $caisseRepo->findProduitsDisponibles(),
            'modesPaiementAutorises' => self::MODES_PAIEMENT_AUTORISES,
            'messageSucces'          => $messageSucces,
            'messageErreur'          => $messageErreur,
            'derniereCommandeId'     => $derniereCommandeId
        ]);
    }

    // Affiche l'interface Caisse (GET /caisse)
    public function index(): void
    {
        $this->afficherCaisse();
    }

    // Enregistre la vente (POST /caisse/encaisser)
    public function encaisser(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Cafthe_Dashboard/Public/caisse');
            exit;
        }

        $idClient = (int)($_POST['id_client'] ?? 0);
        $modePaiement = trim($_POST['mode_paiement'] ?? '');
        $idsProduits = $_POST['produits'] ?? [];
        $quantites = $_POST['quantites'] ?? [];
        $poidsEnvoyes = $_POST['poids'] ?? [];

        if ($idClient <= 0) {
            $this->afficherCaisse(null, 'Veuillez sélectionner un client.');
            return;
        }

        if (!in_array($modePaiement, self::MODES_PAIEMENT_AUTORISES, true)) {
            $this->afficherCaisse(null, 'Mode de paiement invalide.');
            return;
        }

        if (!is_array($idsProduits) || !is_array($quantites) || empty($idsProduits)) {
            $this->afficherCaisse(null, 'Le panier est vide. Ajoutez au moins un produit.');
            return;
        }

        $panier = [];
        foreach ($idsProduits as $index => $idProd) {
            $idP = (int)$idProd;
            $qte = (int)($quantites[$index] ?? 0);
            $poids = (float)($poidsEnvoyes[$index] ?? 1.00);

            if (!in_array($poids, self::POIDS_AUTORISES, true)) {
                $poids = 1.00;
            }

            if ($idP > 0 && $qte > 0) {
                $panier[] = [
                    'id_produit' => $idP,
                    'quantite'   => $qte,
                    'poids'      => $poids
                ];
            }
        }

        if (empty($panier)) {
            $this->afficherCaisse(null, 'Aucune quantité valide dans le panier.');
            return;
        }

        try {
            $pdo = $this->getConnection();
            $caisseRepo = new CaisseRepository($pdo);
            $idCommande = $caisseRepo->enregistrerVente($idClient, $modePaiement, $panier);

            $this->afficherCaisse(
                "Vente enregistrée avec succès (CMD-{$idCommande}). Les stocks ont été mis à jour.",
                null,
                $idCommande
            );
        } catch (Throwable $e) {
            $this->afficherCaisse(null, $e->getMessage());
        }
    }
}