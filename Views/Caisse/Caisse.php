<!-- Views/Caisse/Caisse.php -->
<header class="entete-page">
    <h1 class="titre-page">CAISSE (POS)</h1>
    <p class="sous-titre-page">Enregistrement rapide des ventes en magasin</p>
</header>

<?php if (!empty($messageSucces)): ?>
    <div class="alerte-succes alerte-flex" role="status">
        <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?= htmlspecialchars($messageSucces, ENT_QUOTES, 'UTF-8') ?></span>
        <?php if (!empty($derniereCommandeId)): ?>
            <a href="/Cafthe_Dashboard/Public/commandes/details?id=<?= (int)$derniereCommandeId ?>" class="bouton-or">
                Voir la commande CMD-<?= (int)$derniereCommandeId ?>
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!empty($messageErreur)): ?>
    <div class="alerte-erreur" role="alert">
        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="grille-deux-colonnes">

    <!-- Colonne gauche : Catalogue produits en stock -->
    <section class="carte caisse-catalogue">
        <h2 class="titre-carte-petit">PRODUITS DISPONIBLES</h2>

        <?php if (empty($produits)): ?>
            <p class="texte-gris">Aucun produit en stock disponible.</p>
        <?php else: ?>
            <div class="grille-produits-caisse">
                <?php foreach ($produits as $p): ?>
                    <?php $estVrac = (($p['TYPE_VENTE'] ?? '') === 'Vrac'); ?>
                    <article class="carte-caisse">
                        <div>
                            <span class="caisse-categorie">
                                <?= htmlspecialchars((string)$p['CATEGORIE'], ENT_QUOTES, 'UTF-8') ?>
                                <?= $estVrac ? '• Vrac' : '' ?>
                            </span>
                            <h3 class="caisse-nom-produit">
                                <?= htmlspecialchars((string)$p['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <p class="caisse-stock">
                                Stock : <strong><?= (int)$p['STOCK'] ?> <?= $estVrac ? 'kg' : 'unités' ?></strong> — TVA <?= number_format((float)$p['TVA'], 1, ',', ' ') ?> %
                            </p>

                            <?php if ($estVrac): ?>
                                <select class="champ-sombre select-poids" aria-label="Choisir le poids">
                                    <option value="0.25">250g (<?= number_format((float)$p['PRIX_TTC'] * 0.25, 2, ',', ' ') ?> €)</option>
                                    <option value="0.50">500g (<?= number_format((float)$p['PRIX_TTC'] * 0.50, 2, ',', ' ') ?> €)</option>
                                    <option value="0.75">750g (<?= number_format((float)$p['PRIX_TTC'] * 0.75, 2, ',', ' ') ?> €)</option>
                                    <option value="1.00">1kg (<?= number_format((float)$p['PRIX_TTC'], 2, ',', ' ') ?> €)</option>
                                </select>
                            <?php endif; ?>
                        </div>
                        <div class="caisse-carte-pied">
                            <strong class="texte-or">
                                <?= number_format((float)$p['PRIX_TTC'], 2, ',', ' ') ?> €<?= $estVrac ? ' / kg' : '' ?>
                            </strong>
                            <button type="button"
                                    class="btn-ajouter-panier"
                                    data-id="<?= (int)$p['ID_PRODUIT'] ?>"
                                    data-nom="<?= htmlspecialchars((string)$p['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-vrac="<?= $estVrac ? '1' : '0' ?>"
                                    data-prix-ttc="<?= (float)$p['PRIX_TTC'] ?>"
                                    data-tva="<?= (float)$p['TVA'] ?>"
                                    data-stock="<?= (int)$p['STOCK'] ?>">
                                + Ajouter
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Colonne droite : Panier & Encaissement -->
    <form action="/Cafthe_Dashboard/Public/caisse/encaisser" method="POST" id="form-caisse" class="carte caisse-panier">
        <h2 class="titre-carte-petit">PANIER EN COURS</h2>

        <div class="groupe-champ">
            <label for="id_client" class="etiquette">Client *</label>
            <select id="id_client" name="id_client" required class="champ-sombre">
                <option value="">-- Sélectionner un client --</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?= (int)$c->getId() ?>">
                        <?= htmlspecialchars($c->getPrenom() . ' ' . $c->getNom() . ' (' . $c->getEmail() . ')', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="panier-lignes" class="panier-lignes">
            <p id="panier-vide" class="panier-vide">Aucun article dans le panier.</p>
        </div>

        <!-- Conteneur des champs cachés envoyés en POST -->
        <div id="panier-inputs-caches"></div>

        <!-- Récapitulatif HT / TVA / TTC -->
        <div class="panier-recap">
            <div class="panier-recap-ligne">
                <span class="texte-gris">Total HT :</span>
                <span id="total-ht">0,00 €</span>
            </div>
            <div class="panier-recap-ligne">
                <span class="texte-gris">TVA 5,5 % :</span>
                <span id="total-tva-55">0,00 €</span>
            </div>
            <div class="panier-recap-ligne">
                <span class="texte-gris">TVA 20 % :</span>
                <span id="total-tva-20">0,00 €</span>
            </div>
            <div class="panier-recap-total">
                <span>TOTAL TTC :</span>
                <span id="total-ttc">0,00 €</span>
            </div>
        </div>

        <div class="groupe-champ">
            <label for="mode_paiement" class="etiquette">Mode de paiement *</label>
            <select id="mode_paiement" name="mode_paiement" required class="champ-sombre">
                <?php foreach ($modesPaiementAutorises as $mode): ?>
                    <option value="<?= htmlspecialchars($mode, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($mode, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" id="btn-valider-vente" disabled class="bouton-vert-plein">
            ENCAISSER LA VENTE
        </button>
    </form>

</div>

<script src="/Cafthe_Dashboard/Public/Assets/Js/caisse.js" defer></script>