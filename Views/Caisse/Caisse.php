<!-- Views/Caisse/Caisse.php -->
<div style="margin-bottom: 20px;">
    <h1 style="color: var(--text-light); font-family: 'Tenor Sans', sans-serif;">CAISSE (POS)</h1>
    <p style="color: gray; margin: 5px 0 0 0;">Enregistrement rapide des ventes en magasin</p>
</div>

<?php if (!empty($messageSucces)): ?>
    <div style="background-color: #2a5a2a; color: #99ff99; padding: 12px 15px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <span><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($messageSucces, ENT_QUOTES, 'UTF-8') ?></span>
        <?php if (!empty($derniereCommandeId)): ?>
            <a href="/Cafthe_Dashboard/Public/commandes/details?id=<?= (int)$derniereCommandeId ?>" style="color: #1A1A1A; background-color: var(--gold); padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 0.85em;">
                Voir la commande CMD-<?= (int)$derniereCommandeId ?>
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!empty($messageErreur)): ?>
    <div style="background-color: #5a2a2a; color: #ff9999; padding: 12px 15px; border-radius: 6px; margin-bottom: 20px;">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div style="display: flex; gap: 25px; flex-wrap: wrap; align-items: flex-start;">

    <!-- Colonne gauche : Catalogue produits en stock -->
    <div style="flex: 2; min-width: 340px; background-color: var(--bg-sidebar); padding: 22px; border-radius: 8px; box-sizing: border-box;">
        <h2 style="color: var(--gold); margin-top: 0; font-size: 1.1em;">PRODUITS DISPONIBLES</h2>

        <?php if (empty($produits)): ?>
            <p style="color: gray;">Aucun produit en stock disponible.</p>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px;">
                <?php foreach ($produits as $p): ?>
                    <?php $estVrac = (($p['TYPE_VENTE'] ?? '') === 'Vrac'); ?>
                    <div class="carte-caisse" style="background-color: #252525; border: 1px solid #3a3a3a; border-radius: 6px; padding: 12px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <span style="font-size: 0.75em; color: var(--gold); text-transform: uppercase;">
                                <?= htmlspecialchars((string)$p['CATEGORIE'], ENT_QUOTES, 'UTF-8') ?>
                                <?= $estVrac ? '• Vrac' : '' ?>
                            </span>
                            <h3 style="margin: 4px 0 6px 0; font-size: 0.95em; color: var(--text-light);">
                                <?= htmlspecialchars((string)$p['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <p style="margin: 0; font-size: 0.85em; color: gray;">
                                Stock : <strong><?= (int)$p['STOCK'] ?> <?= $estVrac ? 'kg' : 'unités' ?></strong> — TVA <?= number_format((float)$p['TVA'], 1, ',', ' ') ?> %
                            </p>

                            <?php if ($estVrac): ?>
                                <select class="select-poids" style="margin-top: 8px; width: 100%; padding: 5px; background-color: #333; color: white; border: 1px solid #555; border-radius: 4px; font-size: 0.85em;">
                                    <option value="0.25">250g (<?= number_format((float)$p['PRIX_TTC'] * 0.25, 2, ',', ' ') ?> €)</option>
                                    <option value="0.50">500g (<?= number_format((float)$p['PRIX_TTC'] * 0.50, 2, ',', ' ') ?> €)</option>
                                    <option value="0.75">750g (<?= number_format((float)$p['PRIX_TTC'] * 0.75, 2, ',', ' ') ?> €)</option>
                                    <option value="1.00">1kg (<?= number_format((float)$p['PRIX_TTC'], 2, ',', ' ') ?> €)</option>
                                </select>
                            <?php endif; ?>
                        </div>
                        <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <strong style="color: var(--gold);">
                                <?= number_format((float)$p['PRIX_TTC'], 2, ',', ' ') ?> €<?= $estVrac ? ' / kg' : '' ?>
                            </strong>
                            <button type="button"
                                    class="btn-ajouter-panier"
                                    data-id="<?= (int)$p['ID_PRODUIT'] ?>"
                                    data-nom="<?= htmlspecialchars((string)$p['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-vrac="<?= $estVrac ? '1' : '0' ?>"
                                    data-prix-ttc="<?= (float)$p['PRIX_TTC'] ?>"
                                    data-tva="<?= (float)$p['TVA'] ?>"
                                    data-stock="<?= (int)$p['STOCK'] ?>"
                                    style="background-color: var(--gold); color: #1A1A1A; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 0.85em;">
                                + Ajouter
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Colonne droite : Panier & Encaissement -->
    <form action="/Cafthe_Dashboard/Public/caisse/encaisser" method="POST" id="form-caisse" style="flex: 1; min-width: 320px; background-color: var(--bg-sidebar); padding: 22px; border-radius: 8px; box-sizing: border-box;">
        <h2 style="color: var(--gold); margin-top: 0; font-size: 1.1em;">PANIER EN COURS</h2>

        <div style="margin-bottom: 14px;">
            <label for="id_client" style="display: block; margin-bottom: 5px; font-size: 0.9em;">Client *</label>
            <select id="id_client" name="id_client" required style="width: 100%; padding: 8px; background-color: #333; color: white; border: 1px solid #555; border-radius: 4px;">
                <option value="">-- Sélectionner un client --</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?= (int)$c->getId() ?>">
                        <?= htmlspecialchars($c->getPrenom() . ' ' . $c->getNom() . ' (' . $c->getEmail() . ')', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="panier-lignes" style="margin-bottom: 16px; border-top: 1px solid #333; border-bottom: 1px solid #333; padding: 10px 0; min-height: 60px;">
            <p id="panier-vide" style="color: gray; margin: 0; font-size: 0.9em;">Aucun article dans le panier.</p>
        </div>

        <!-- Conteneur des champs cachés envoyés en POST -->
        <div id="panier-inputs-caches"></div>

        <!-- Récapitulatif HT / TVA / TTC -->
        <div style="font-size: 0.9em; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                <span style="color: gray;">Total HT :</span>
                <span id="total-ht">0,00 €</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                <span style="color: gray;">TVA 5,5 % :</span>
                <span id="total-tva-55">0,00 €</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: gray;">TVA 20 % :</span>
                <span id="total-tva-20">0,00 €</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 1.2em; font-weight: bold; color: var(--gold); border-top: 1px solid #444; padding-top: 8px;">
                <span>TOTAL TTC :</span>
                <span id="total-ttc">0,00 €</span>
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="mode_paiement" style="display: block; margin-bottom: 5px; font-size: 0.9em;">Mode de paiement *</label>
            <select id="mode_paiement" name="mode_paiement" required style="width: 100%; padding: 8px; background-color: #333; color: white; border: 1px solid #555; border-radius: 4px;">
                <?php foreach ($modesPaiementAutorises as $mode): ?>
                    <option value="<?= htmlspecialchars($mode, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($mode, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" id="btn-valider-vente" disabled style="background-color: var(--gold); color: #1A1A1A; padding: 12px 16px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; opacity: 0.5;">
            ENCAISSER LA VENTE
        </button>
    </form>

</div>

<script src="/Cafthe_Dashboard/Public/Assets/Js/caisse.js" defer></script>