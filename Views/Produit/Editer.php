<!-- PAGE MODIFIER UN PRODUIT -->

<header class="entete-page">
    <h1 class="titre-page-or">MODIFIER LE PRODUIT</h1>
    <a href="/Cafthe_Dashboard/Public/produits" class="lien-retour">← Retour au stock</a>
</header>

<!-- L'URL contient l'ID du produit à modifier -->
 <!-- "POST" - Modifier un produit -->
<form action="/Cafthe_Dashboard/Public/produits/modifier?id=<?= (int)$produit->getId() ?>" method="POST" class="formulaire-produit">
    
    <!-- Nom -->
    <div class="groupe-champ">
        <label for="nom" class="etiquette">Nom du produit *</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($produit->getNom(), ENT_QUOTES, 'UTF-8') ?>" required class="champ-natif">
    </div>

    <!-- Catégorie, Type de produit + Type de vente -->
    <div class="ligne-champs">
        <div class="col-1">
            <label for="categorie" class="etiquette">Catégorie *</label>
            <select id="categorie" name="categorie" required class="champ-natif">
                <option value="Café" <?= $produit->getCategorie() === 'Café' ? 'selected' : '' ?>>Café</option>
                <option value="Thé" <?= $produit->getCategorie() === 'Thé' ? 'selected' : '' ?>>Thé</option>
                <option value="Accessoire" <?= $produit->getCategorie() === 'Accessoire' ? 'selected' : '' ?>>Accessoire</option>
                <option value="Coffret" <?= $produit->getCategorie() === 'Coffret' ? 'selected' : '' ?>>Coffret</option>
            </select>
        </div>
        <div class="col-1">
            <label for="type" class="etiquette">Type *</label>
            <select id="type" name="type" required class="champ-natif">
                <option value="Grains" <?= $produit->getType() === 'Grains' ? 'selected' : '' ?>>Grains</option>
                <option value="Moulu" <?= $produit->getType() === 'Moulu' ? 'selected' : '' ?>>Moulu</option>
                <option value="Noir" <?= $produit->getType() === 'Noir' ? 'selected' : '' ?>>Thé Noir</option>
                <option value="Vert" <?= $produit->getType() === 'Vert' ? 'selected' : '' ?>>Thé Vert</option>
                <option value="Infusion" <?= $produit->getType() === 'Infusion' ? 'selected' : '' ?>>Infusion</option>
                <option value="N/A" <?= $produit->getType() === 'N/A' || $produit->getType() === null || $produit->getType() === '' ? 'selected' : '' ?>>Autre / N/A</option>
            </select>
        </div>
        <div class="col-1">
            <label for="type_vente" class="etiquette">Type de vente *</label>
            <select id="type_vente" name="type_vente" required class="champ-natif">
                <option value="Unité" <?= $produit->getTypeVente() === 'Unité' ? 'selected' : '' ?>>Unité</option>
                <option value="Vrac" <?= $produit->getTypeVente() === 'Vrac' ? 'selected' : '' ?>>Vrac (au poids)</option>
            </select>
        </div>
    </div>

    <!-- Description -->
    <div class="groupe-champ">
        <label for="description" class="etiquette">Description *</label>
        <!-- Pour un textarea, la valeur se met ENTRE les balises (sans espaces avant/après) -->
        <textarea id="description" name="description" required rows="3" class="champ-natif"><?= htmlspecialchars((string)$produit->getDescription(), ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <!-- Prix HT, TVA + Stock  -->
    <div class="ligne-champs">
        <div class="col-1">
            <label for="prix_ht" class="etiquette">Prix HT (€) *</label>
            <input type="number" id="prix_ht" step="0.01" min="0" name="prix_ht" value="<?= htmlspecialchars((string)$produit->getPrixHt(), ENT_QUOTES, 'UTF-8') ?>" required class="champ-natif">
        </div>
        <div class="col-1">
            <label for="tva" class="etiquette">TVA (%) *</label>
            <select id="tva" name="tva" required class="champ-natif">
                <option value="5.5" <?= (float)$produit->getTva() === 5.5 ? 'selected' : '' ?>>5.5 % (Thé/Café)</option>
                <option value="20" <?= (float)$produit->getTva() === 20.0 ? 'selected' : '' ?>>20 % (Accessoires)</option>
            </select>
        </div>
        <div class="col-1">
            <label for="stock" class="etiquette">Stock *</label>
            <input type="number" id="stock" min="0" name="stock" value="<?= htmlspecialchars((string)$produit->getStock(), ENT_QUOTES, 'UTF-8') ?>" required class="champ-natif">
        </div>
    </div>

    <!-- Image -->
    <div class="groupe-champ-large">
        <label for="images" class="etiquette">Nom de l'image (ex: photo.webp)</label>
        <input type="text" id="images" name="images" value="<?= htmlspecialchars((string)$produit->getImages(), ENT_QUOTES, 'UTF-8') ?>" class="champ-natif">
    </div>

    <button type="submit" class="bouton-vert-plein">ENREGISTRER LES MODIFICATIONS</button>
</form>