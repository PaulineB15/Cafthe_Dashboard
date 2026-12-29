<!-- PAGE LOGIN -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Empêche les moteurs de recherche d'indexer le dashboard -->
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion - Dashboard CafThé</title>
    <link rel="stylesheet" href="/Cafthe_Dashboard/Public/Assets/Css/Style.css?v=2">
    <link rel="stylesheet" href="/Cafthe_Dashboard/Public/Assets/Css/responsive.css?v=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="page-connexion">

    <main class="boite-connexion"> 

        <!-- Logo + titre -->
        <header class="connexion-entete">
            <img src="/Cafthe_Dashboard/Public/Assets/Images/logo.webp" alt="Logo CafThé" class="connexion-logo">
            <h1 class="connexion-titre">CONNEXION</h1>
            <p class="connexion-sous-titre">Accès réservé à l'équipe CafThé</p>
        </header>

        <!-- Message d'erreur "Email ou mot de passe incorrect" -->
        <?php if (!empty($erreur)): ?>
            <!-- RGAA ARIA = "role=alert" - pour lecteur d'écran à signaler une alerte -->
            <div class="alerte-erreur" role="alert">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire connexion -->
        <form action="/Cafthe_Dashboard/Public/login" method="POST">
            
            <div class="groupe-champ">
                <label for="email" class="etiquette">Adresse email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($emailSaisi ?? '') ?>" required class="champ-sombre">
            </div>

            <div class="groupe-champ-large">
                <label for="mot_de_passe" class="etiquette">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required class="champ-sombre">
            </div>

            <button type="submit" class="bouton-vert-plein">
                SE CONNECTER
            </button>
            <a>Mot de passe oublié ?</a>

        </form>
        </main>

</body>
</html>