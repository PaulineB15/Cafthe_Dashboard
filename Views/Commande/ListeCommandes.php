<!-- Views/Commande/ListeCommandes.php -->
<div style="margin-bottom: 20px;">
    <h1 style="color: var(--text-light); font-family: 'Tenor Sans', sans-serif;">COMMANDES</h1>
    <p style="color: gray; margin: 5px 0 0 0;">Suivi et traitement des commandes clients</p>
</div>

<div style="background-color: var(--bg-sidebar); padding: 25px; border-radius: 8px; box-sizing: border-box;">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 18px;">
        <h2 style="color: var(--gold); margin: 0; font-size: 1.1em;">
            LISTE DES COMMANDES (<?= count($commandes) ?>)
        </h2>

        <form action="/Cafthe_Dashboard/Public/commandes" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input type="text" name="q" value="<?= htmlspecialchars($recherche ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="N° commande, client..." style="padding: 7px 10px; background-color: #333; color: white; border: 1px solid #555; border-radius: 4px;">

            <select name="statut" style="padding: 7px 10px; background-color: #333; color: white; border: 1px solid #555; border-radius: 4px;">
                <option value="">Tous les statuts</option>
                <?php foreach ($statutsAutorises as $st): ?>
                    <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($statutSelectionne === $st) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" style="background-color: var(--gold); color: #1A1A1A; padding: 7px 14px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                Filtrer
            </button>

            <?php if ($recherche !== '' || $statutSelectionne !== ''): ?>
                <a href="/Cafthe_Dashboard/Public/commandes" style="color: gray; padding: 7px 10px; text-decoration: none; font-size: 0.9em;">
                    Réinitialiser
                </a>
            <?php endif; ?>
        </form>
    </div>

    <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-light); font-size: 0.9em;">
        <thead style="border-bottom: 1px solid var(--gold);">
            <tr>
                <th style="padding: 10px;">N° COMMANDE</th>
                <th style="padding: 10px;">DATE</th>
                <th style="padding: 10px;">CLIENT</th>
                <th style="padding: 10px;">CANAL</th>
                <th style="padding: 10px;">MONTANT</th>
                <th style="padding: 10px;">STATUT</th>
                <th style="padding: 10px;">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($commandes)): ?>
                <tr><td colspan="7" style="padding: 12px; color: gray;">Aucune commande trouvée.</td></tr>
            <?php else: ?>
                <?php foreach ($commandes as $cmd): ?>
                    <tr style="border-bottom: 1px solid #333;">
                        <td style="padding: 10px; font-weight: bold;">CMD-<?= (int)$cmd->getId() ?></td>
                        <td style="padding: 10px;"><?= htmlspecialchars($cmd->getDateCommande(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="padding: 10px;"><?= htmlspecialchars($cmd->getNomCompletClient(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="padding: 10px;"><?= htmlspecialchars($cmd->getModeCommande(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="padding: 10px;"><?= number_format($cmd->getMontantTotal(), 2, ',', ' ') ?> €</td>
                        <td style="padding: 10px;"><?= $cmd->estEnMagasin() ? '' : htmlspecialchars($cmd->getStatut(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="/Cafthe_Dashboard/Public/commandes/details?id=<?= (int)$cmd->getId() ?>" style="color: var(--gold); text-decoration: none;">
                                <i class="fa-solid fa-eye"></i> Détails
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>