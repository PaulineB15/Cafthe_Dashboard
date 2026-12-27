
<!-- PAGE GESTION DES STOCKS -->

<header class="entete-page-actions">
    <h1 class="titre-page">STOCK</h1>
    <a href="/Cafthe_Dashboard/Public/produits/creer" class="bouton-vert">+ AJOUTER UN PRODUIT</a>
</header>

<!-- Barre recherche + filtre avancé -->
<!-- "GET" - Récupère/lit les produits -->
<form role="search" method="GET" action="" class="barre-filtres">
    
    <div class="col-2">
        <!-- RGAA - for="recherche" relie le label à l'input id="recherche" -->
        <label for="recherche" class="etiquette-grise">Rechercher (Nom ou Réf)</label>
        <input type="text" id="recherche" name="recherche" value="<?= htmlspecialchars($recherche ?? '') ?>" placeholder="Ex: Café, REF-5..." class="champ-sombre">
    </div>

    <div class="col-1">
        <label for="categorie" class="etiquette-grise">Catégorie</label>
        <select id="categorie" name="categorie" class="champ-sombre">
            <option value="">Toutes les catégories</option>
            <option value="Café" <?= (isset($categorie) && $categorie === 'Café') ? 'selected' : '' ?>>Café</option>
            <option value="Thé" <?= (isset($categorie) && $categorie === 'Thé') ? 'selected' : '' ?>>Thé</option>
            <option value="Accessoire" <?= (isset($categorie) && $categorie === 'Accessoire') ? 'selected' : '' ?>>Accessoire</option>
            <option value="Coffret" <?= (isset($categorie) && $categorie === 'Coffret') ? 'selected' : '' ?>>Coffret</option>
        </select>
    </div>

    <div>
        <button type="submit" class="bouton-or">
            <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Search.svg" alt="" aria-hidden="true"> Filtrer
        </button>
        <a href="/Cafthe_Dashboard/Public/produits" class="lien-reinitialiser">Réinitialiser</a>
    </div>
</form>


<!-- Tableau des commandes -->
<table class="tableau tableau-compact">
    <thead>
        <tr>
            <!-- RGAA - scope="col" relie chaque en-tête à sa colonne -->
            <th scope="col">IMAGE</th>
            <th scope="col">SKU</th>
            <th scope="col">NOM</th>
            <th scope="col">CATÉGORIE</th>
            <th scope="col">TYPE</th> 
            <th scope="col">DESCRIPTION</th>
            <th scope="col">TYPE VENTE</th>
            <th scope="col">PRIX HT</th>
            <th scope="col">TVA</th>
            <th scope="col">PRIX TTC</th>
            <th scope="col">STOCK</th>
            <th scope="col">ACTIONS</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($produits as $produit): ?>
        <tr>
            <!-- Affichage des images produits en miniature -->
            <td data-label="Image">
                <?php if ($produit->getImages()): ?>
                    <img src="/Cafthe_Dashboard/Public/Assets/Images/<?= htmlspecialchars($produit->getImages()) ?>" alt="<?= htmlspecialchars($produit->getNom()) ?>" class="miniature-produit">
                <?php else: ?>
                    <div class="miniature-vide">N/A</div>
                <?php endif; ?>
            </td>
            
            <!-- SKU -->
            <td data-label="SKU">REF-<?= htmlspecialchars((string)$produit->getId()) ?></td>
            
            <!-- Nom -->
            <td data-label="Nom" class="texte-gras"><?= htmlspecialchars($produit->getNom()) ?></td>

            <!-- Catégorie -->
            <td data-label="Catégorie"><?= htmlspecialchars($produit->getCategorie()) ?></td>

            <!-- Type (Grains, Moulu, etc.) -->
            <td data-label="Type"><?= htmlspecialchars((string)$produit->getType()) ?></td>

            <!-- Description -->
            <td data-label="Description" class="description-courte"><?= htmlspecialchars(substr((string)$produit->getDescription(), 0, 30)) ?>...</td>
            
            <!-- Type ventes -->
            <td data-label="Type vente"><?= htmlspecialchars((string)$produit->getTypeVente()) ?></td>
            
            <!-- Prix HT -->
            <td data-label="Prix HT"><?= number_format((float)$produit->getPrixHt(), 2, ',', ' ') ?> €</td>
            
            <!-- TVA -->
            <td data-label="TVA"><?= number_format((float)$produit->getTva(), 1, ',', ' ') ?> %</td>
            
            <!-- Prix TTC -->
            <td data-label="Prix TTC"><?= number_format((float)$produit->getPrixTtc(), 2, ',', ' ') ?> €</td>
            
            <!-- Stock -->
            <td data-label="Stock">
                <span class="badge <?= $produit->getStock() <= 10 ? 'badge-danger' : 'badge-succes' ?>">
                    <?= htmlspecialchars((string)$produit->getStock()) ?>
                </span>
            </td>
            
            <!-- Actions -->
            <td data-label="Actions" class="colonne-actions">
                <a href="/Cafthe_Dashboard/Public/produits/editer?id=<?= (int)$produit->getId() ?>" class="lien-action-or" title="Modifier le produit">
                    <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Modifier.svg" alt="Modifier un produit">
                </a>
                <a href="/Cafthe_Dashboard/Public/produits/supprimer?id=<?= (int)$produit->getId() ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');" class="lien-action-rouge" title="Supprimer le produit">
                    <img src="/Cafthe_Dashboard/Public/Assets/Images/Icones/Poubelle.svg" alt="Supprimer un produit">
                </a>
</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>