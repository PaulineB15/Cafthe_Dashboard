<?php
// App/Repositories/CaisseRepository.php

class CaisseRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Récupère tous les produits actifs avec un stock > 0 pour la caisse
    public function findProduitsDisponibles(): array
    {
        $sql = "SELECT ID_PRODUIT, NOM_PRODUIT, CATEGORIE, TYPE_VENTE, PRIX_HT, PRIX_TTC, TVA, STOCK
                FROM produit
                WHERE EST_ACTIF = 1 AND STOCK > 0
                ORDER BY CATEGORIE ASC, NOM_PRODUIT ASC";

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Enregistre une vente complète en magasin (commande + lignes + décrémentation stock)
     * @param int    $idClient
     * @param string $modePaiement ('CB', 'Espèces', 'Chèque')
     * @param array  $panier       Liste d'éléments ['id_produit' => int, 'quantite' => int, 'poids' => float]
     * @return int   L'ID de la commande créée
     */
    public function enregistrerVente(int $idClient, string $modePaiement, array $panier): int
    {
        $this->db->beginTransaction();

        try {
            $montantTotal = 0.0;
            $totauxParProduit = [];

            // 1. Vérification des prix et calcul du montant exact
            $stmtProduit = $this->db->prepare("
                SELECT ID_PRODUIT, NOM_PRODUIT, TYPE_VENTE, PRIX_TTC, STOCK
                FROM produit
                WHERE ID_PRODUIT = :id AND EST_ACTIF = 1
                FOR UPDATE
            ");

            foreach ($panier as $article) {
                $idProduit = (int)$article['id_produit'];
                $quantite = (int)$article['quantite'];
                $poids = (float)($article['poids'] ?? 1.0);

                if ($quantite <= 0) {
                    continue;
                }

                $stmtProduit->execute(['id' => $idProduit]);
                $produit = $stmtProduit->fetch();

                if (!$produit) {
                    throw new RuntimeException("Un des produits sélectionnés n'est plus disponible.");
                }

                // Si le produit n'est pas en vrac, le coefficient reste 1
                $coefPoids = ($produit['TYPE_VENTE'] === 'Vrac') ? $poids : 1.0;

                // Calcul du prix exact (identique au front React)
                $montantTotal += (float)$produit['PRIX_TTC'] * $coefPoids * $quantite;

                // Cumul par produit pour respecter la clé primaire (ID_PRODUIT, ID_COMMANDE)
                if (!isset($totauxParProduit[$idProduit])) {
                    $totauxParProduit[$idProduit] = [
                        'nom'      => $produit['NOM_PRODUIT'],
                        'stock'    => (int)$produit['STOCK'],
                        'qte_base' => 0.0
                    ];
                }
                $totauxParProduit[$idProduit]['qte_base'] += ($coefPoids * $quantite);
            }

            if (empty($totauxParProduit)) {
                throw new RuntimeException("Le panier ne contient aucun article valide.");
            }

            // Vérification finale du stock (arrondi à l'entier supérieur car STOCK est un INT)
            $lignesValidees = [];
            foreach ($totauxParProduit as $idProduit => $infos) {
                $qteADecrementer = (int)ceil($infos['qte_base']);
                if ($infos['stock'] < $qteADecrementer) {
                    throw new RuntimeException(
                        "Stock insuffisant pour « " . $infos['nom'] . " » (disponible : " . $infos['stock'] . ")."
                    );
                }
                $lignesValidees[] = [
                    'id_produit' => $idProduit,
                    'quantite'   => $qteADecrementer
                ];
            }

            // 2. Insertion de la commande (en magasin : pas de statut de livraison)
            $stmtCommande = $this->db->prepare("
                INSERT INTO commande (
                    DATE_COMMANDE, STATUT_COMMANDE, MODE_COMMANDE, MODE_PAIEMENT, DATE_PAIEMENT, MONTANT_TOTAL, ID_CLIENT
                ) VALUES (
                    CURDATE(), NULL, 'Magasin', :mode_paiement, CURDATE(), :montant_total, :id_client
                )
            ");
            $stmtCommande->execute([
                'mode_paiement' => $modePaiement,
                'montant_total' => round($montantTotal, 2),
                'id_client'     => $idClient
            ]);

            $idCommande = (int)$this->db->lastInsertId();

            // 3. Insertion dans contenir + décrémentation du stock
            $stmtContenir = $this->db->prepare("
                INSERT INTO contenir (ID_PRODUIT, ID_COMMANDE, QUANTITE_COMMANDEE)
                VALUES (:id_produit, :id_commande, :quantite)
            ");

            $stmtStock = $this->db->prepare("
                UPDATE produit
                SET STOCK = STOCK - :quantite
                WHERE ID_PRODUIT = :id_produit
            ");

            foreach ($lignesValidees as $ligne) {
                $stmtContenir->execute([
                    'id_produit'  => $ligne['id_produit'],
                    'id_commande' => $idCommande,
                    'quantite'    => $ligne['quantite']
                ]);

                $stmtStock->execute([
                    'quantite'   => $ligne['quantite'],
                    'id_produit' => $ligne['id_produit']
                ]);
            }

            $this->db->commit();
            return $idCommande;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
} 