<?php
// App/Repositories/CommandeRepository.php

class CommandeRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** @return Commande[] */
    public function findAll(string $recherche = '', string $statut = ''): array
    {
        $sql = "SELECT c.ID_COMMANDE, c.DATE_COMMANDE, c.STATUT_COMMANDE, c.MODE_COMMANDE,
                       c.MODE_PAIEMENT, c.DATE_PAIEMENT, c.MONTANT_TOTAL, c.ID_CLIENT,
                       cl.NOM_CLIENT, cl.PRENOM_CLIENT
                FROM commande c
                JOIN client cl ON c.ID_CLIENT = cl.ID_CLIENT
                WHERE 1=1";

        $params = [];

        if ($recherche !== '') {
            $sql .= " AND (cl.NOM_CLIENT LIKE :rechercheNom
                           OR cl.PRENOM_CLIENT LIKE :recherchePrenom
                           OR CAST(c.ID_COMMANDE AS CHAR) LIKE :rechercheId)";
            $motCle = '%' . $recherche . '%';
            $params['rechercheNom'] = $motCle;
            $params['recherchePrenom'] = $motCle;
            $params['rechercheId'] = $motCle;
        }

        if ($statut !== '') {
            $sql .= " AND c.STATUT_COMMANDE = :statut";
            $params['statut'] = $statut;
        }

        $sql .= " ORDER BY c.DATE_COMMANDE DESC, c.ID_COMMANDE DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $commandes = [];
        foreach ($stmt->fetchAll() as $row) {
            $commandes[] = $this->hydrater($row);
        }

        return $commandes;
    }

    public function findById(int $id): ?Commande
    {
        $sql = "SELECT c.ID_COMMANDE, c.DATE_COMMANDE, c.STATUT_COMMANDE, c.MODE_COMMANDE,
                       c.MODE_PAIEMENT, c.DATE_PAIEMENT, c.MONTANT_TOTAL, c.ID_CLIENT,
                       cl.NOM_CLIENT, cl.PRENOM_CLIENT
                FROM commande c
                JOIN client cl ON c.ID_CLIENT = cl.ID_CLIENT
                WHERE c.ID_COMMANDE = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrater($row) : null;
    }

    // Produits contenus dans une commande (table contenir + produit)
    public function findProduitsByCommande(int $idCommande): array
    {
        $sql = "SELECT p.ID_PRODUIT, p.NOM_PRODUIT, p.CATEGORIE, p.PRIX_TTC,
                       ct.QUANTITE_COMMANDEE,
                       (p.PRIX_TTC * ct.QUANTITE_COMMANDEE) AS sous_total
                FROM contenir ct
                JOIN produit p ON ct.ID_PRODUIT = p.ID_PRODUIT
                WHERE ct.ID_COMMANDE = :id_commande
                ORDER BY p.NOM_PRODUIT ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_commande' => $idCommande]);
        return $stmt->fetchAll();
    }

    // Informations de livraison liées à la commande (si existante)
    public function findLivraisonByCommande(int $idCommande): ?array
    {
        $sql = "SELECT NUMERO_BL, CHOIX_TRANSPORTEUR, DELAI_LIVRAISON, DATE_LIVRAISON
                FROM livraison
                WHERE ID_COMMANDE = :id_commande
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_commande' => $idCommande]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    // Mise à jour du statut d'une commande
    public function updateStatut(int $idCommande, string $nouveauStatut): void
    {
        $sql = "UPDATE commande
                SET STATUT_COMMANDE = :statut
                WHERE ID_COMMANDE = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'statut' => $nouveauStatut,
            'id'     => $idCommande
        ]);
    }

    private function hydrater(array $row): Commande
    {
        return new Commande(
            (int)$row['ID_COMMANDE'],
            $row['DATE_COMMANDE'] ?? null,
            $row['STATUT_COMMANDE'] ?? null,
            $row['MODE_COMMANDE'] ?? null,
            $row['MODE_PAIEMENT'] ?? null,
            $row['DATE_PAIEMENT'] ?? null,
            (float)($row['MONTANT_TOTAL'] ?? 0),
            (int)$row['ID_CLIENT'],
            $row['NOM_CLIENT'] ?? null,
            $row['PRENOM_CLIENT'] ?? null
        );
    }
}