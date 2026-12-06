<!-- Views/Commande/DetailsCommande.php -->
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="color: var(--text-light); font-family: 'Tenor Sans', sans-serif; margin: 0;">
            COMMANDE CMD-<?= (int)$commande->getId() ?>
        </h1>
        <p style="color: gray; margin: 5px 0 0 0;">
            Passée le <?= htmlspecialchars($commande->getDateCommande(), ENT_QUOTES, 'UTF-8') ?>
            par <a href="/Cafthe_Dashboard/Public/clients/details?id=<?= (int)$commande->getIdClient() ?>" style="color: var(--gold); text-decoration: none;">
                <?= htmlspecialchars($commande->getNomCompletClient(), ENT_QUOTES, 'UTF-8') ?>
            </a>
        </p>
    </div>

    <a href="/Cafthe_Dashboard/Public/commandes" style="color: var(--text-light); padding: 8px 14px; border: 1px solid #555; border-radius: 4px; text-decoration: none; font-size: 0.9em;">
        Retour aux commandes
    </a>
</div>

<?php if (!empty($messageSucces)): ?>
    <div style="background-color: #2a5a2a; color: #99ff99; padding: 12px 15px; border-radius: 6px; margin-bottom: 20px;">
        <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($messageSucces, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if (!empty($messageErreur)): ?>
    <div style="background-color: #5a2a2a; color: #ff9999; padding: 12px 15px; border-radius: 6px; margin-bottom: 20px;">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<!-- Bloc Infos & Changement de statut -->
<div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 25px;">

    <div style="flex: 1; min-width: 260px; background-color: var(--bg-sidebar); padding: 20px; border-radius: 8px;">
        <h3 style="color: var(--gold); margin-top: 0; font-size: 1em;">INFORMATIONS GÉNÉRALES</h3>
        <p style="margin: 6px 0;"><strong>Canal :</strong> <?= htmlspecialchars($commande->getModeCommande(), ENT_QUOTES, 'UTF-8') ?></p>
        <p style="margin: 6px 0;"><strong>Paiement :</strong> <?= htmlspecialchars($commande->getModePaiement(), ENT_QUOTES, 'UTF-8') ?></p>
        <p style="margin: 6px 0;"><strong>Date paiement :</strong> <?= htmlspecialchars($commande->getDatePaiement(), ENT_QUOTES, 'UTF-8') ?></p>
        <p style="margin: 10px 0 0 0; font-size: 1.15em;">
            <strong>Total TTC :</strong> <span style="color: var(--gold);"><?= number_format($commande->getMontantTotal(), 2, ',', ' ') ?> €</span>
        </p>
    </div>

    <?php if (!$commande->estEnMagasin()): ?>
        <div style="flex: 1; min-width: 260px; background-color: var(--bg-sidebar); padding: 20px; border-radius: 8px;">
            <h3 style="color: var(--gold); margin-top: 0; font-size: 1em;">LIVRAISON</h3>
            <?php if ($livraison): ?>
                <p style="margin: 6px 0;"><strong>N° BL :</strong> <?= (int)$livraison['NUMERO_BL'] ?></p>
                <p style="margin: 6px 0;"><strong>Transporteur :</strong> <?= htmlspecialchars((string)($livraison['CHOIX_TRANSPORTEUR'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>
                <p style="margin: 6px 0;"><strong>Délai :</strong> <?= (int)($livraison['DELAI_LIVRAISON'] ?? 0) ?> jour(s)</p>
                <p style="margin: 6px 0;"><strong>Date prévue :</strong> <?= htmlspecialchars((string)($livraison['DATE_LIVRAISON'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>
            <?php else: ?>
                <p style="color: gray; margin: 0;">Aucune information de livraison enregistrée pour cette commande.</p>
            <?php endif; ?>
        </div>

        <form action="/Cafthe_Dashboard/Public/commandes/statut?id=<?= (int)$commande->getId() ?>" method="POST" style="flex: 1; min-width: 260px; background-color: var(--bg-sidebar); padding: 20px; border-radius: 8px;">
            <h3 style="color: var(--gold); margin-top: 0; font-size: 1em;">METTRE À JOUR LE STATUT</h3>
            <div style="margin-bottom: 12px;">
                <label for="statut" style="display: block; margin-bottom: 6px; font-size: 0.9em;">Statut actuel : <strong><?= htmlspecialchars($commande->getStatut(), ENT_QUOTES, 'UTF-8') ?></strong></label>
                <select id="statut" name="statut" style="width: 100%; padding: 9px; background-color: #333; color: white; border: 1px solid #555; border-radius: 4px;">
                    <?php foreach ($statutsAutorises as$st): ?>
                        <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($commande->getStatut() ===$st) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" style="background-color: var(--gold); color: #1A1A1A; padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
                ENREGISTRER LE STATUT
            </button>
        </form>
    <?php endif; ?>

</div>

<!-- Produits commandés -->
<div style="background-color: var(--bg-sidebar); padding: 22px; border-radius: 8px;">
    <h3 style="color: var(--gold); margin-top: 0;">PRODUITS COMMANDÉS</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-light); font-size: 0.9em;">
        <thead style="border-bottom: 1px solid var(--gold);">
            <tr>
                <th style="padding: 10px;">PRODUIT</th>
                <th style="padding: 10px;">CATÉGORIE</th>
                <th style="padding: 10px;">PRIX UNITAIRE TTC</th>
                <th style="padding: 10px;">QUANTITÉ</th>
                <th style="padding: 10px;">SOUS-TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($produits)): ?>
                <tr><td colspan="5" style="padding: 12px; color: gray;">Aucun produit associé à cette commande.</td></tr>
            <?php else: ?>
                <?php foreach ($produits as$prod): ?>
                    <tr style="border-bottom: 1px solid #333;">
                        <td style="padding: 10px;"><?= htmlspecialchars((string)$prod['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="padding: 10px;"><?= htmlspecialchars((string)($prod['CATEGORIE'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="padding: 10px;"><?= number_format((float)$prod['PRIX_TTC'], 2, ',', ' ') ?> €</td>
                        <td style="padding: 10px;"><?= (int)$prod['QUANTITE_COMMANDEE'] ?></td>
                        <td style="padding: 10px; font-weight: bold;"><?= number_format((float)$prod['sous_total'], 2, ',', ' ') ?> €</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>