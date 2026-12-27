
<!-- PAGE AJOUTER UN PRODUIT -->

<header class="entete-page">
    <h1 class="titre-page-or">AJOUTER UN PRODUIT</h1>
    <a href="/Cafthe_Dashboard/Public/produits" class="lien-retour">← Retour au stock</a>
</header>

<!-- "POST" - Ajout de produits -->
<form action="/Cafthe_Dashboard/Public/produits/enregistrer" method="POST" class="formulaire-produit">
    
    <!-- Nom -->
    <div class="groupe-champ">
        <label for="nom" class="etiquette">Nom du produit *</label>
        <input type="text" id="nom" name="nom" required class="champ-natif">
    </div>
    
    <!-- Catégorie, Type de produit + Type de vente -->
    <div class="ligne-champs">
        <div class="col-1">
            <label for="categorie" class="etiquette">Catégorie *</label>
            <select id="categorie" name="categorie" required class="champ-natif">
                <option value="Café">Café</option>
                <option value="Thé">Thé</option>
                <option value="Accessoire">Accessoire</option>
                <option value="Coffret">Coffret</option>
            </select>
        </div>
        <div class="col-1">
            <label for="type" class="etiquette">Type *</label>
            <select id="type" name="type" required class="champ-natif">
                <option value="Grains">Grains</option>
                <option value="Moulu">Moulu</option>
                <option value="Noir">Thé Noir</option>
                <option value="Vert">Thé Vert</option>
                <option value="Infusion">Infusion</option>
                <option value="N/A">Autre / N/A</option>
            </select>
        </div>
        <div class="col-1">
            <label for="type_vente" class="etiquette">Type de vente *</label>
            <select id="type_vente" name="type_vente" required class="champ-natif">
                <option value="Unité">Unité</option>
                <option value="Vrac">Vrac (au poids)</option>
            </select>
        </div>
    </div>

    <!-- Description -->
    <div class="groupe-champ">
        <label for="description" class="etiquette">Description *</label>
        <textarea id="description" name="description" required rows="3" class="champ-natif"></textarea>
    </div>

    <!-- Prix HT, TVA + Stock -->
    <div class="ligne-champs">
        <div class="col-1">
            <label for="prix_ht" class="etiquette">Prix HT (€) *</label>
            <input type="number" id="prix_ht" step="0.01" min="0" name="prix_ht" required class="champ-natif">
        </div>
        <div class="col-1">
            <label for="tva" class="etiquette">TVA (%) *</label>
            <select id="tva" name="tva" required class="champ-natif">
                <option value="5.5">5.5 % (Thé/Café)</option>
                <option value="20">20 % (Accessoires)</option>
            </select>
        </div>
        <div class="col-1">
            <label for="stock" class="etiquette">Stock *</label>
            <input type="number" id="stock" min="0" name="stock" required class="champ-natif">
        </div>
    </div>

    <!-- Image -->
    <div class="groupe-champ-large">
        <label for="images" class="etiquette">Nom de l'image (ex: photo.webp)</label>
        <input type="text" id="images" name="images" class="champ-natif">
    </div>

    <button type="submit" class="bouton-vert-plein">ENREGISTRER LE PRODUIT</button>
</form>