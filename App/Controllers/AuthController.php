<?php
// FICHIER - POUR LOGIN

class AuthController
{
    // Affiche le formulaire de connexion (GET /login)
    public function login(): void
    {
        // Si l'employé est déjà connecté -> redirige vers l'accueil
        if (isset($_SESSION['employe'])) {
            header('Location: /Cafthe_Dashboard/Public/');
            exit;
        }

        View::render('Auth/Login', [
            'erreur' => null,
            'emailSaisi' => ''
        ], null);
    }

    // Traite la soumission du formulaire de connexion (POST /login)
    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Cafthe_Dashboard/Public/login');
            exit;
        }

        // Récupération + nettoyage des champs saisis
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        // Vérification côté serveur que les champs ne sont pas vides
        if ($email === '' || $motDePasse === '') {
            View::render('Auth/Login', [
                'erreur' => 'Veuillez renseigner votre adresse email et votre mot de passe.',
                'emailSaisi' => $email
            ], null);
            return;
        }

        // Connexion à la BDD + recherche de l'employé par email
        $config = require __DIR__ . '/../../Config/Database.php';
        $pdo = (new Database($config))->getConnection();
        $employeRepo = new EmployeRepository($pdo);
        $employe = $employeRepo->findByEmail($email);

        // Vérification de l'existence du compte employé + du mot de passe haché
        $hashStocke = $employe?->getMotDePasseHash() ?? '';
        if (!$employe || !password_verify($motDePasse, $hashStocke)) {
            View::render('Auth/Login', [
                'erreur' => 'Identifiants incorrects.',
                'emailSaisi' => $email
            ], null);
            return;
        }

        // Sécuriser de la session + enregistrement de l'employé connecté
        session_regenerate_id(true);
        $_SESSION['employe'] = [
            'id'     => $employe->getId(),
            'nom'    => $employe->getNom(),
            'prenom' => $employe->getPrenom(),
            'email'  => $employe->getEmail(),
            'role'   => $employe->getRole()
        ];
        $_SESSION['dernier_acces'] = time();

        // Redirection vers le tableau de bord
        header('Location: /Cafthe_Dashboard/Public/');
        exit;
    }

    // Déconnecte l'utilisateur et détruit la session (GET /logout)
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: /Cafthe_Dashboard/Public/login');
        exit;
    }



    //  MOT DE PASSE OUBLIÉ 

    // 1. Affiche formulaire "Mot de passe oublié" (GET /mot-de-passe-oublie)
    public function motDePasseOublie(): void
    {
        $messageSucces = null;
        $messageErreur = null;
        $lienTestLocal = null;

        require __DIR__ . '/../../Views/Auth/MotDePasseOublie.php';
    }

    // 2. Génère token + lien réinitialisation (POST /mot-de-passe-oublie)
    public function envoyerLienReset(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Cafthe_Dashboard/Public/mot-de-passe-oublie');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $messageSucces = null;
        $messageErreur = null;
        $lienTestLocal = null;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $messageErreur = 'Veuillez saisir une adresse email valide.';
            require __DIR__ . '/../../Views/Auth/MotDePasseOublie.php';
            return;
        }

        $config = require __DIR__ . '/../../Config/Database.php';
        $pdo = (new Database($config))->getConnection();
        $repo = new EmployeRepository($pdo);
        $employe = $repo->findByEmail($email);

        if ($employe) {
            // Génère token (64 caractères hexadécimaux)
            $tokenBrut = bin2hex(random_bytes(32));
            // Stocke uniquement son empreinte SHA-256 en BDD (sécurité en cas de fuite)
            $tokenHash = hash('sha256', $tokenBrut);
            // Expiration du token = 30 mins
            $expiration = date('Y-m-d H:i:s', time() + 1800);

            $repo->enregistrerResetToken($employe->getId(), $tokenHash, $expiration);

            // Construction du lien temporaire
            $protocole = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $hote = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $lienReset = "{$protocole}://{$hote}/Cafthe_Dashboard/Public/reinitialiser-mot-de-passe?token={$tokenBrut}";

            // En local (Laragon), on affiche le lien pour pouvoir tester sans serveur SMTP
            if (in_array($hote, ['localhost', '127.0.0.1'], true)) {
                $lienTestLocal = $lienReset;
            } else {
                // En production (Plesk), envoi de l'email
                @mail(
                    $employe->getEmail(),
                    'CafThé - Réinitialisation de votre mot de passe',
                    "Bonjour,\n\nCliquez sur ce lien (valable 30 minutes) pour définir un nouveau mot de passe :\n{$lienReset}\n\nSi vous n'êtes pas à l'origine de cette demande, ignorez cet email.",
                    "From: no-reply@cafthe.fr\r\nContent-Type: text/plain; charset=UTF-8\r\n"
                );
            }
        }

        // Message volontairement neutre pour ne pas révéler si l'email existe en BDD
        $messageSucces = 'Si cette adresse est associée à un compte, un lien de réinitialisation valable 30 minutes a été envoyé.';
        require __DIR__ . '/../../Views/Auth/MotDePasseOublie.php';
    }

    // 3. Affiche formulaire du nouveau MDP (GET /reinitialiser-mot-de-passe?token=...)
    public function reinitialiserMotDePasse(): void
    {
        $token = trim($_GET['token'] ?? '');
        $messageErreur = null;
        $messageSucces = null;
        $tokenValide = false;

        if ($token !== '') {
            $config = require __DIR__ . '/../../Config/Database.php';
            $pdo = (new Database($config))->getConnection();
            $repo = new EmployeRepository($pdo);

            $employe = $repo->findByResetToken(hash('sha256', $token));
            if ($employe) {
                $tokenValide = true;
            } else {
                $messageErreur = 'Ce lien de réinitialisation est invalide ou a expiré.';
            }
        } else {
            $messageErreur = 'Lien de réinitialisation manquant.';
        }

        require __DIR__ . '/../../Views/Auth/ReinitialiserMotDePasse.php';
    }

    // 4. Enregistre le nouveau MDP (POST /reinitialiser-mot-de-passe)
    public function enregistrerNouveauMotDePasse(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Cafthe_Dashboard/Public/login');
            exit;
        }

        $token = trim($_POST['token'] ?? '');
        $nouveauMdp = $_POST['nouveau_mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation_mot_de_passe'] ?? '';

        $messageErreur = null;
        $messageSucces = null;
        $tokenValide = false;

        $config = require __DIR__ . '/../../Config/Database.php';
        $pdo = (new Database($config))->getConnection();
        $repo = new EmployeRepository($pdo);

        $employe = ($token !== '') ? $repo->findByResetToken(hash('sha256', $token)) : null;

        if (!$employe) {
            $messageErreur = 'Ce lien de réinitialisation est invalide ou a expiré.';
            require __DIR__ . '/../../Views/Auth/ReinitialiserMotDePasse.php';
            return;
        }

        $tokenValide = true;

        // Vérification du MDP (16 caractères min + 1 caractère spécial)
        if (strlen($nouveauMdp) < 16 || !preg_match('/[\W_]/', $nouveauMdp)) {
            $messageErreur = 'Le mot de passe doit contenir au moins 16 caractères et au moins 1 caractère spécial.';
            require __DIR__ . '/../../Views/Auth/ReinitialiserMotDePasse.php';
            return;
        }

        if ($nouveauMdp !== $confirmation) {
            $messageErreur = 'Les deux mots de passe ne correspondent pas.';
            require __DIR__ . '/../../Views/Auth/ReinitialiserMotDePasse.php';
            return;
        }

        // Hachage bcrypt + invalidation immédiate du token
        $hash = password_hash($nouveauMdp, PASSWORD_BCRYPT);
        $repo->reinitialiserMotDePasse($employe->getId(), $hash);

        $tokenValide = false;
        $messageSucces = 'Votre mot de passe a bien été mis à jour. Vous pouvez maintenant vous connecter.';
        require __DIR__ . '/../../Views/Auth/ReinitialiserMotDePasse.php';
    }
}