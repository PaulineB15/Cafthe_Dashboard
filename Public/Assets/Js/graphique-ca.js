// GRAPHIQUE POUR CA

// Attend que tout le HTML de la page soit chargé avant de chercher le <canvas>
document.addEventListener('DOMContentLoaded', () => {

    // Récupère balise <canvas> via id 'graphiqueCA'
    const canvas = document.getElementById('graphiqueCA');
    // Sécurité : si pas sur la page d'accueil (pas de canvas) -> arrêt du script
    if (!canvas) return;

    // Lit attributs "data-labels" + "data-valeurs" posés par PHP.
    // "canvas.dataset.labels" récupère le texte JSON + "JSON.parse()" -> retransforme en vrai tableau JS.
    //  "|| '[]'" = sécurité : si attribut vide ->  un tableau vide.
    const labels = JSON.parse(canvas.dataset.labels || '[]');
    const valeurs = JSON.parse(canvas.dataset.valeurs || '[]');


    // Initialise Chart.js sur canvas   
    new Chart(canvas, {
        // Type de graphique : 'line' (courbe) ou 'bar' (barres)
        type: 'line',

        // Données à afficher
        data: {
        labels: labels, // Axe X (les mois)
            datasets: [{
                label: 'Chiffre d\'affaires (€)',
                data: valeurs, // Axe Y (les montants)
                borderColor: '#C5A059',               // Couleur de la ligne (or CafThé)
                backgroundColor: 'rgba(197, 160, 89, 0.15)', // Dégradé transparent sous la courbe
                borderWidth: 2,                       // Épaisseur de la ligne
                pointBackgroundColor: '#C5A059',    // Couleur des points
                pointRadius: 4,                       // Taille des points
                fill: true,                           // Active le remplissage sous la courbe
                tension: 0.3                          // Arrondit légèrement la courbe (0 = lignes droites)
            }]
        },

        // Options d'affichage + comportement
        options: {
            responsive: true,            // Graphique s'adapte à la largeur du conteneur
            maintainAspectRatio: false,  // Permet de suivre la hauteur fixée en CSS (260px)
            plugins: {
                // Masque la légende en haut car le titre <h2> de la carte suffit déjà
                legend: {
                    display: false
                },
                // Personnalisation de l'infobulle au survol d'un point
                tooltip: {
                    callbacks: {
                        // Formate le nombre (ex: 1 240,50 €)
                        label: (context) => context.parsed.y.toLocaleString('fr-FR', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) + ' €'
                    }
                }
            },

            // Réglage des axes X (bas) et Y (gauche)
            scales: {
                x: {
                    ticks: { color: '#aaa' },                       // Couleur du texte des mois
                    grid: { color: 'rgba(255, 255, 255, 0.05)' }    // Lignes verticales très discrètes
                },
                y: {
                    beginAtZero: true,                              // L'axe commence toujours à 0 €
                    ticks: {
                        color: '#aaa',
                        callback: (value) => value + ' €'           // Ajoute " €" après chaque graduation
                    },
                    grid: { color: 'rgba(255, 255, 255, 0.08)' }    // Lignes horizontales discrètes
                }
            }
        }
    });
});