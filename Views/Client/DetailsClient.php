
<!-- PAGE DETAILS CLIENTS -->

<header class="entete-page-actions">
    <div>
        <!-- Prénom + Nom client -->
        <h1 class="titre-page">
            <?= htmlspecialchars($client->getPrenom() . ' ' . $client->getNom(), ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <!-- Email + Téléphone -->
        <p class="sous-titre-page">
            <?= htmlspecialchars($client->getEmail(), ENT_QUOTES, 'UTF-8') ?>
            <?php if ($client->getTelephone() !== ''): ?>
                — <?= htmlspecialchars($client->getTelephone(), ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="groupe-boutons">
        <a href="/Cafthe_Dashboard/Public/clients/editer?id=<?= (int)$client->getId() ?>" class="bouton-or">
            Modifier la fiche
        </a>
        <a href="/Cafthe_Dashboard/Public/clients" class="bouton-contour">
            Retour à la liste
        </a>
    </div>
</header>


<!-- STATISTIQUES PERSONNALISEES (Cahier des charges 5.5) -->

<!-- Nbr Commandes -->
<section class="ligne-cartes" aria-label="Statistiques du client">
    <article class="carte-kpi">
        <p class="kpi-label">Commandes passées</p>
        <h2 class="kpi-valeur"><?= (int)($stats['nb_commandes'] ?? 0) ?></h2>
    </article>

    <!-- Panier Moyen -->
    <article class="carte-kpi">
        <p class="kpi-label">Panier moyen</p>
        <h2 class="kpi-valeur-or"><?= number_format((float)($stats['panier_moyen'] ?? 0), 2, ',', ' ') ?> €</h2>
    </article>

    <!-- Produits favoris -->
    <article class="carte carte-large">
        <h3 class="titre-carte">PRODUITS FAVORIS</h3>
        <?php if (empty($produitsFavoris)): ?>
            <p class="texte-gris">Aucun produit acheté pour ce client.</p>
        <?php else: ?>
            <ul class="liste-simple liste-espacee">
                <?php foreach ($produitsFavoris as $fav): ?>
                    <li>
                        <span><?= htmlspecialchars((string)$fav['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= (int)$fav['qte_totale'] ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<!-- Historique Commandes -->
<section class="carte">
    <h3 class="titre-carte">HISTORIQUE DES ACHATS</h3>
    <table class="tableau">
        <thead>
            <tr>
                <!-- RGAA "scope="col" - lecteur d'écran -> cellule + titre (ex: Montant: 42 euros) -->
                <th scope="col">N° COMMANDE</th>
                <th scope="col">DATE</th>
                <th scope="col">CANAL</th>
                <th scope="col">MONTANT</th>
                <th scope="col">STATUT</th>
            </tr>
        </thead>

        <tbody>
            <!-- Message succès -->
            <?php if (empty($commandes)): ?>
                <tr><td colspan="5" class="tableau-vide">Aucune commande enregistrée.</td></tr>

            <!-- Message succès -->
            <?php else: ?>
                <?php foreach ($commandes as $cmd): ?>
                    <tr>
                        <td data-label="N° Commande">CMD-<?= (int)$cmd['ID_COMMANDE'] ?></td>
                        <td data-label="Date"><?= htmlspecialchars((string)($cmd['DATE_COMMANDE'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Canal"><?= htmlspecialchars((string)($cmd['MODE_COMMANDE'] ?? 'Standard'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Montant"><?= number_format((float)$cmd['MONTANT_TOTAL'], 2, ',', ' ') ?> €</td>
                        <td data-label="Statut"><?= htmlspecialchars((string)($cmd['STATUT_COMMANDE'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>