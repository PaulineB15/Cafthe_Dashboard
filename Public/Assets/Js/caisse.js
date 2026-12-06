
document.addEventListener('DOMContentLoaded', () => {
    const panier = new Map();
    const conteneurLignes = document.getElementById('panier-lignes');
    const conteneurInputs = document.getElementById('panier-inputs-caches');
    const btnValider = document.getElementById('btn-valider-vente');

    const elHt = document.getElementById('total-ht');
    const elTva55 = document.getElementById('total-tva-55');
    const elTva20 = document.getElementById('total-tva-20');
    const elTtc = document.getElementById('total-ttc');

    const formaterEuro = (val) => val.toFixed(2).replace('.', ',') + ' €';

    function rendrePanier() {
        conteneurLignes.innerHTML = '';
        conteneurInputs.innerHTML = '';

        if (panier.size === 0) {
            conteneurLignes.innerHTML = '<p style="color: gray; margin: 0; font-size: 0.9em;">Aucun article dans le panier.</p>';
            elHt.textContent = '0,00 €';
            elTva55.textContent = '0,00 €';
            elTva20.textContent = '0,00 €';
            elTtc.textContent = '0,00 €';
            btnValider.disabled = true;
            btnValider.style.opacity = '0.5';
            return;
        }

        let totalHt = 0;
        let tva55 = 0;
        let tva20 = 0;
        let totalTtc = 0;

        panier.forEach((item, cle) => {
            const prixUnitaireTtc = item.prixTtcBase * item.poids;
            const sousTotalTtc = prixUnitaireTtc * item.quantite;
            const sousTotalHt = sousTotalTtc / (1 + item.tva / 100);
            const montantTva = sousTotalTtc - sousTotalHt;

            totalTtc += sousTotalTtc;
            totalHt += sousTotalHt;
            if (Math.abs(item.tva - 5.5) < 0.1) {
                tva55 += montantTva;
            } else {
                tva20 += montantTva;
            }

            const libellePoids = item.estVrac ? ` (${item.poids === 1 ? '1kg' : (item.poids * 1000) + 'g'})` : '';

            const ligne = document.createElement('div');
            ligne.style.cssText = 'display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 6px 0; border-bottom: 1px solid #2c2c2c; font-size: 0.9em;';
            ligne.innerHTML = `
                <div style="flex: 1;">
                    <strong>${item.nom}${libellePoids}</strong><br>
                    <small style="color: gray;">${formaterEuro(prixUnitaireTtc)} × ${item.quantite}</small>
                </div>
                <div style="display: flex; align-items: center; gap: 6px;">
                    <button type="button" data-action="moins" data-cle="${cle}" style="background:#333; color:white; border:1px solid #555; width:24px; height:24px; border-radius:4px; cursor:pointer;">-</button>
                    <span>${item.quantite}</span>
                    <button type="button" data-action="plus" data-cle="${cle}" style="background:#333; color:white; border:1px solid #555; width:24px; height:24px; border-radius:4px; cursor:pointer;">+</button>
                    <button type="button" data-action="suppr" data-cle="${cle}" style="background:transparent; color:#ff7777; border:none; cursor:pointer; margin-left:4px;"><i class="fa-solid fa-trash"></i></button>
                </div>
            `;
            conteneurLignes.appendChild(ligne);

            const inputProd = document.createElement('input');
            inputProd.type = 'hidden';
            inputProd.name = 'produits[]';
            inputProd.value = item.id;

            const inputQte = document.createElement('input');
            inputQte.type = 'hidden';
            inputQte.name = 'quantites[]';
            inputQte.value = item.quantite;

            const inputPoids = document.createElement('input');
            inputPoids.type = 'hidden';
            inputPoids.name = 'poids[]';
            inputPoids.value = item.poids;

            conteneurInputs.appendChild(inputProd);
            conteneurInputs.appendChild(inputQte);
            conteneurInputs.appendChild(inputPoids);
        });

        elHt.textContent = formaterEuro(totalHt);
        elTva55.textContent = formaterEuro(tva55);
        elTva20.textContent = formaterEuro(tva20);
        elTtc.textContent = formaterEuro(totalTtc);
        btnValider.disabled = false;
        btnValider.style.opacity = '1';
    }

    document.querySelectorAll('.btn-ajouter-panier').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = parseInt(btn.dataset.id, 10);
            const estVrac = btn.dataset.vrac === '1';
            const carte = btn.closest('.carte-caisse');
            const selectPoids = carte ? carte.querySelector('.select-poids') : null;
            const poids = (estVrac && selectPoids) ? parseFloat(selectPoids.value) : 1.0;

            const cle = `${id}_${poids}`;
            const stock = parseInt(btn.dataset.stock, 10);
            const existant = panier.get(cle);

            if (existant) {
                if ((existant.quantite + 1) * poids <= stock) {
                    existant.quantite += 1;
                }
            } else {
                panier.set(cle, {
                    id,
                    nom: btn.dataset.nom,
                    estVrac,
                    poids,
                    prixTtcBase: parseFloat(btn.dataset.prixTtc),
                    tva: parseFloat(btn.dataset.tva),
                    stock,
                    quantite: 1
                });
            }
            rendrePanier();
        });
    });

    conteneurLignes.addEventListener('click', (e) => {
        const bouton = e.target.closest('button[data-action]');
        if (!bouton) return;

        const cle = bouton.dataset.cle;
        const action = bouton.dataset.action;
        const item = panier.get(cle);
        if (!item) return;

        if (action === 'plus' && (item.quantite + 1) * item.poids <= item.stock) {
            item.quantite += 1;
        } else if (action === 'moins') {
            item.quantite -= 1;
            if (item.quantite <= 0) panier.delete(cle);
        } else if (action === 'suppr') {
            panier.delete(cle);
        }
        rendrePanier();
    });
});
