<?php
// App/Models/Commande.php

class Commande
{
    private int $id;
    private ?string $dateCommande;
    private ?string $statut;
    private ?string $modeCommande;
    private ?string $modePaiement;
    private ?string $datePaiement;
    private float $montantTotal;
    private int $idClient;
    private ?string $nomClient;
    private ?string $prenomClient;

    public function __construct(
        int $id,
        ?string $dateCommande,
        ?string $statut,
        ?string $modeCommande,
        ?string $modePaiement,
        ?string $datePaiement,
        float $montantTotal,
        int $idClient,
        ?string $nomClient = null,
        ?string $prenomClient = null
    ) {
        $this->id = $id;
        $this->dateCommande = $dateCommande;
        $this->statut = $statut;
        $this->modeCommande = $modeCommande;
        $this->modePaiement = $modePaiement;
        $this->datePaiement = $datePaiement;
        $this->montantTotal = $montantTotal;
        $this->idClient = $idClient;
        $this->nomClient = $nomClient;
        $this->prenomClient = $prenomClient;
    }

    public function getId(): int { return $this->id; }
    public function getDateCommande(): string { return $this->dateCommande ?? '-'; }
    public function getStatut(): string { return $this->statut ?? ''; }
    public function estEnMagasin(): bool { return $this->modeCommande === 'Magasin'; }
    public function getModeCommande(): string { return $this->modeCommande ?? '-'; }
    public function getModePaiement(): string { return $this->modePaiement ?? 'Non renseigné'; }
    public function getDatePaiement(): string { return $this->datePaiement ?? '-'; }
    public function getMontantTotal(): float { return $this->montantTotal; }
    public function getIdClient(): int { return $this->idClient; }
    public function getNomClient(): string { return $this->nomClient ?? ''; }
    public function getPrenomClient(): string { return $this->prenomClient ?? ''; }
    public function getNomCompletClient(): string
    {
        return trim($this->getPrenomClient() . ' ' . $this->getNomClient());
    }
}