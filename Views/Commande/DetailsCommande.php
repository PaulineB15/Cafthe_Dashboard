<!-- PAGE DETAILS COMMANDE -->

<header class="entete-page-actions">
    <div>
        <h1 class="titre-page">
            COMMANDE CMD-<?= (int)$commande->getId() ?>
        </h1>
        <p class="sous-titre-page">
            Passée le <?= htmlspecialchars($commande->getDateCommande(), ENT_QUOTES, 'UTF-8') ?>
            par <a href="/Cafthe_Dashboard/Public/clients/details?id=<?= (int)$commande->getIdClient() ?>" class="lien-action-or">
                <?= htmlspecialchars($commande->getNomCompletClient(), ENT_QUOTES, 'UTF-8') ?>
            </a>
        </p>
    </div>
    <a href="/Cafthe_Dashboard/Public/commandes" class="bouton-contour">
        Retour aux commandes
    </a>
</header>

<!-- Message succès - Statut de la commande -->
 <!-- PHP vérifie si la variable contient du texte (ex. : « Status de la commande mis à jour »). -->
<?php if (!empty($messageSucces)): ?>
    <!-- role="status" : annonce le message de confirmation sans couper la lecture -->
    <div class="alerte-succes" role="status">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?= htmlspecialchars($messageSucces, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<!-- Message erreur - Statut invalide -->
<?php if (!empty($messageErreur)): ?>
     <!-- role="alert" : annonce immédiatement l'erreur au lecteur d'écran -->
    <div class="alerte-erreur" role="alert">
        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>


<!-- BLOC INFOS, LIVRAISON + CHANGEMENT STATUT COMMANDE -->
<section class="ligne-cartes">

    <article class="carte carte-col">
        <h2 class="titre-carte-petit">INFORMATIONS GÉNÉRALES</h2>
        <p class="detail-ligne"><strong>Canal :</strong> <?= htmlspecialchars($commande->getModeCommande(), ENT_QUOTES, 'UTF-8') ?></p>
        <p class="detail-ligne"><strong>Paiement :</strong> <?= htmlspecialchars($commande->getModePaiement(), ENT_QUOTES, 'UTF-8') ?></p>
        <p class="detail-ligne"><strong>Date paiement :</strong> <?= htmlspecialchars($commande->getDatePaiement(), ENT_QUOTES, 'UTF-8') ?></p>
        <p class="detail-total">
            <strong>Total TTC :</strong> <span class="texte-or"><?= number_format($commande->getMontantTotal(), 2, ',', ' ') ?> €</span>
        </p>
    </article>

    <!-- Condition - Non affichage du statut livraison car commande en magasin -->
    <?php if (!$commande->estEnMagasin()): ?>
        <article class="carte carte-col">
            <h2 class="titre-carte-petit">LIVRAISON</h2>
            <?php if ($livraison): ?>
                <p class="detail-ligne"><strong>N° BL :</strong> <?= (int)$livraison['NUMERO_BL'] ?></p>
                <p class="detail-ligne"><strong>Transporteur :</strong> <?= htmlspecialchars((string)($livraison['CHOIX_TRANSPORTEUR'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>
                <p class="detail-ligne"><strong>Délai :</strong> <?= (int)($livraison['DELAI_LIVRAISON'] ?? 0) ?> jour(s)</p>
                <p class="detail-ligne"><strong>Date prévue :</strong> <?= htmlspecialchars((string)($livraison['DATE_LIVRAISON'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>
            <?php else: ?>
                <p class="texte-gris">Aucune information de livraison enregistrée pour cette commande.</p>
            <?php endif; ?>
            </article>

        <form action="/Cafthe_Dashboard/Public/commandes/statut?id=<?= (int)$commande->getId() ?>" method="POST" class="carte carte-col">
            <h2 class="titre-carte-petit">METTRE À JOUR LE STATUT</h2>
            <div class="groupe-champ">
                <label for="statut" class="etiquette">Statut actuel : <strong><?= htmlspecialchars($commande->getStatut(), ENT_QUOTES, 'UTF-8') ?></strong></label>
                <select id="statut" name="statut" class="champ-sombre">
                    <?php foreach ($statutsAutorises as $st): ?>
                        <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($commande->getStatut() === $st) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="bouton-vert-plein">
                ENREGISTRER LE STATUT
            </button>
        </form>
    <?php endif; ?>
</section>


<!-- Produits commandés -->
<section class="carte">
    <h2 class="titre-carte">PRODUITS COMMANDÉS</h2>
    <table class="tableau">
        <thead>
            <tr>
                <!-- RGAA "scope="col" - lecteur d'écran -> cellule + titre (ex: Produit: Coffret "Signature") -->
                <th scope="col">PRODUIT</th>
                <th scope="col">CATÉGORIE</th>
                <th scope="col">PRIX UNITAIRE TTC</th>
                <th scope="col">QUANTITÉ</th>
                <th scope="col">SOUS-TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($produits)): ?>
                <tr><td colspan="5" class="tableau-vide">Aucun produit associé à cette commande.</td></tr>
            <?php else: ?>
                <?php foreach ($produits as $prod): ?>
                    <tr>
                        <td data-label="Produit"><?= htmlspecialchars((string)$prod['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Catégorie"><?= htmlspecialchars((string)($prod['CATEGORIE'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Prix unitaire TTC"><?= number_format((float)$prod['PRIX_TTC'], 2, ',', ' ') ?> €</td>
                        <td data-label="Quantité"><?= (int)$prod['QUANTITE_COMMANDEE'] ?></td>
                        <td data-label="Sous-total" class="texte-gras"><?= number_format((float)$prod['sous_total'], 2, ',', ' ') ?> €</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>