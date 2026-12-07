<!-- Views/Commande/ListeCommandes.php -->
<div class="entete-page">
    <h1 class="titre-page">COMMANDES</h1>
    <p class="sous-titre-page">Suivi et traitement des commandes clients</p>
</div>

<div class="carte-spacieuse">
    <div class="entete-recherche">
        <h2 class="titre-carte-petit">
            LISTE DES COMMANDES (<?= count($commandes) ?>)
        </h2>

        <form action="/Cafthe_Dashboard/Public/commandes" method="GET" class="formulaire-recherche">
            <input type="text" name="q" value="<?= htmlspecialchars($recherche ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="N° commande, client..." class="champ-sombre">

            <select name="statut" class="champ-sombre">
                <option value="">Tous les statuts</option>
                <?php foreach ($statutsAutorises as $st): ?>
                    <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($statutSelectionne === $st) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="bouton-or">
                Filtrer
            </button>

            <?php if ($recherche !== '' || $statutSelectionne !== ''): ?>
                <a href="/Cafthe_Dashboard/Public/commandes" class="lien-reinitialiser">
                    Réinitialiser
                </a>
            <?php endif; ?>
        </form>
    </div>

    <table class="tableau">
        <thead>
            <tr>
                <th>N° COMMANDE</th>
                <th>DATE</th>
                <th>CLIENT</th>
                <th>CANAL</th>
                <th>MONTANT</th>
                <th>STATUT</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($commandes)): ?>
                <tr><td colspan="7" class="tableau-vide">Aucune commande trouvée.</td></tr>
            <?php else: ?>
                <?php foreach ($commandes as $cmd): ?>
                    <tr>
                        <td data-label="N° Commande" class="texte-gras">CMD-<?= (int)$cmd->getId() ?></td>
                        <td data-label="Date"><?= htmlspecialchars($cmd->getDateCommande(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Client"><?= htmlspecialchars($cmd->getNomCompletClient(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Canal"><?= htmlspecialchars($cmd->getModeCommande(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Montant"><?= number_format($cmd->getMontantTotal(), 2, ',', ' ') ?> €</td>
                        <td data-label="Statut"><?= $cmd->estEnMagasin() ? '' : htmlspecialchars($cmd->getStatut(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Actions" class="colonne-actions">
                            <a href="/Cafthe_Dashboard/Public/commandes/details?id=<?= (int)$cmd->getId() ?>" class="lien-action-or">
                                <i class="fa-solid fa-eye"></i> Détails
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>