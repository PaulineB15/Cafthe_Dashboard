<!-- PAGE ACCUEIL - DASHBOARD -->

<header class="entete-page">
    <h1 class="titre-page">ACCUEIL</h1>
</header>

<!-- SECTION 1 : 4 CARDS KPI (Indicateurs clés de performance) -->
<section class="ligne-kpi" aria-label="Indicateurs clés de performance">
    
    <!-- Chiffre d'affaires -->
    <article class="carte-kpi">
        <p class="kpi-label">Chiffre d'affaires</p>
        <h2 class="kpi-valeur-or"><?= number_format((float)$caTotal, 2, ',', ' ') ?> €</h2>
        <small class="texte-gris">À ce jour</small>
    </article>

    <!-- Commandes à traiter -->
    <article class="carte-kpi">
        <p class="kpi-label">Commandes</p>
        <h2 class="kpi-valeur"><?= (int)$nbCommandes ?></h2>
        <small class="texte-gris">À traiter</small>
    </article>

    <!-- Panier moyen -->
    <article class="carte-kpi">
        <p class="kpi-label">Panier Moyen</p>
        <h2 class="kpi-valeur"><?= number_format((float)$panierMoyen, 2, ',', ' ') ?> €</h2>
        <small class="texte-gris">Sur toutes les commandes</small>
    </article>

    <!-- Nombre de clients -->
    <article class="carte-kpi">
        <p class="kpi-label">Total Clients</p>
        <h2 class="kpi-valeur"><?= (int)$nbClients ?></h2>
        <small class="texte-gris">Inscrits</small>
    </article>

</section>

<!-- SECTION 2 : Graphiques + Listes -->
<section class="ligne-cartes" aria-label="Activité récente et alertes">
    
    <!-- Colonne Principale (Graphique & Dernières commandes) -->
    <div class="colonne-principale">
        
        <!-- Graphique : Évolution du Chiffre d'Affaires -->
        <article class="carte">
            <h2 class="titre-carte">ÉVOLUTION DU CHIFFRE D'AFFAIRES</h2>
            <div class="zone-graphique">
                <!-- "canvas" = zone de dessin vide utilisée/Chart.js -->
                <!-- "json_encode()" = traduit tableaux ($caLabels et $caValeurs) PHP en JSON (lu / Javascript) -->
                <!-- "htmlspecialchars()" - protège les guillemets du JSON pour ne pas casser l'attribut HTML -->
                <canvas id="graphiqueCA"
                        role="img"
                        aria-label="Graphique d'évolution du chiffre d'affaires par mois"
                        data-labels="<?= htmlspecialchars(json_encode($caLabels), ENT_QUOTES, 'UTF-8') ?>"
                        data-valeurs="<?= htmlspecialchars(json_encode($caValeurs), ENT_QUOTES, 'UTF-8') ?>">
                </canvas>
            </div>
        </article>

        <!-- Dernières Commandes (Dynamique) -->
        <article class="carte">
            <h2 class="titre-carte">DERNIÈRES COMMANDES</h2>
            <table class="tableau">
                <thead>
                    <tr>
                        <!-- RGAA "scope="col" - lecteur d'écran (ex: N° COMMANDE: CMD-1033) -->
                        <th scope="col">N° COMMANDE</th>
                        <th scope="col">CLIENT</th>
                        <th scope="col">MONTANT</th>
                        <th scope="col">STATUT</th>
                    </tr>
                </thead>

            
                <tbody>
                    <!-- Condition - Commande non trouvée -->
                    <?php if (empty($dernieresCommandes)): ?>
                        <tr><td colspan="4" class="tableau-vide">Aucune commande pour le moment.</td></tr>

                    <!-- Condition - Commande trouvée -->    
                    <?php else: ?>
                        <?php foreach ($dernieresCommandes as $cmd): ?>
                        <tr>
                            <td data-label="N°">CMD-<?= (int)$cmd['ID_COMMANDE'] ?></td>
                            <td data-label="Client"><?= htmlspecialchars($cmd['NOM_CLIENT'] . ' ' . $cmd['PRENOM_CLIENT'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Montant"><?= number_format((float)$cmd['MONTANT_TOTAL'], 2, ',', ' ') ?> €</td>
                            <td data-label="Statut">
                                <!-- Changement de couleur selon le statut -->
                                <?php 
                                    $classeStatut = 'badge-defaut';
                                    if ($cmd['STATUT_COMMANDE'] === 'En attente') { $classeStatut = 'badge-attente'; }
                                    elseif ($cmd['STATUT_COMMANDE'] === 'Livrée') { $classeStatut = 'badge-succes'; }
                                ?>
                                <span class="badge <?= $classeStatut ?>">
                                    <?= htmlspecialchars((string)$cmd['STATUT_COMMANDE'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </article>
    </div>

    <!-- Top Produits (Dynamique en fonction du nbre de ventes) -->
    <aside class="carte">
        <h2 class="titre-carte">TOP PRODUITS</h2>
        <ul class="liste-simple">
            <?php if (empty($topProduits)): ?>
                <li class="texte-gris">Aucune vente enregistrée pour le moment.</li>
            <?php else: ?>
                <?php foreach ($topProduits as $top): ?>
                    <?php $qte = (int)($top['total_ventes'] ?? 0); ?>
                    <li>
                        <strong><?= htmlspecialchars((string)$top['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?></strong> <br>
                        <span class="texte-or texte-gras"><?= $qte ?></span>
                        <span class="texte-gris"><?= $qte > 1 ? 'Ventes' : 'Vente' ?></span>
                        
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </aside>

    <!-- Alertes Stocks (Dynamique) -->
    <aside class="carte-alerte-stock">
        <h2 class="titre-alerte-stock">ALERTES STOCK</h2>
        <ul class="liste-simple">
            <?php if (empty($alertesStock)): ?>
                <li class="texte-gris">Aucune alerte, les stocks sont bons !</li>
            <?php else: ?>
                <?php foreach ($alertesStock as $alerte): ?>
                <li>
                    <strong><?= htmlspecialchars((string)$alerte['NOM_PRODUIT'], ENT_QUOTES, 'UTF-8') ?></strong> <br>
                    <span class="texte-gris">Stock : </span> 
                    <span class="texte-rouge texte-gras"><?= (int)$alerte['STOCK'] ?></span>
                </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </aside>
</section>

<!-- Chargement de la librairie Chart.js depuis un serveur externe -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Script personnalisé qui lit les données du canvas + dessine le graphique (doit être chargé APRÈS Chart.js) -->
<script src="/Cafthe_Dashboard/Public/Assets/Js/graphique-ca.js"></script>