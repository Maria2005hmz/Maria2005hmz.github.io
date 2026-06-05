<?php
require_once 'config.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName  = trim($_POST['firstName'] ?? '');
    $lastName   = trim($_POST['lastName'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $password   = $_POST['password'] ?? '';
    $confirmPwd = $_POST['confirmPwd'] ?? '';
    $wilaya     = trim($_POST['wilaya'] ?? '');

    if (!$firstName || !$lastName) {
        $error = "Veuillez entrer votre prénom et nom.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } elseif (!preg_match('/^\+213\s?[0-9]{3}\s?[0-9]{2}\s?[0-9]{2}\s?[0-9]{2}$/', $phone)) {
        $error = "Numéro invalide. Format: +213 XXX XX XX XX";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($password !== $confirmPwd) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (!$wilaya) {
        $error = "Veuillez sélectionner votre wilaya.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users 
                (first_name, last_name, email, phone, wilaya, password) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$firstName, $lastName, $email, $phone, $wilaya, $hashedPassword]);

            $_SESSION['user_id']    = $pdo->lastInsertId();
            $_SESSION['first_name'] = $firstName;
            $_SESSION['last_name']  = $lastName;
            $_SESSION['email']      = $email;

            header("Location: confirm.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Œil Trompé</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* === GARDE TON CSS EXACT, NE CHANGE RIEN === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0c0a05;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            position: relative;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: radial-gradient(circle at 30% 20%, rgba(224,108,46,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .register-container {
            max-width: 520px; width: 100%;
            background: #14100b;
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.8), 0 0 0 1px rgba(255,140,50,0.15);
            overflow: hidden;
            transition: transform 0.25s ease;
            animation: fadeSlide 0.5s ease-out;
        }
        .register-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 30px 50px -15px rgba(0,0,0,0.9), 0 0 0 1px rgba(255,120,30,0.3);
        }
        .form-header {
            background: linear-gradient(135deg, #1f170f 0%, #0f0c07 100%);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 3px solid #e06c2e;
        }
        .form-header h1 {
            font-size: 2.1rem; font-weight: 700;
            background: linear-gradient(135deg, #f09b5a, #e06c2e);
            background-clip: text; -webkit-background-clip: text; color: transparent;
            margin-bottom: 0.5rem;
        }
        .form-header p { color: #c8aa7a; font-size: 0.95rem; opacity: 0.9; }
        .form-header .icon-leaf { color: #e06c2e; font-size: 2rem; margin-bottom: 0.5rem; }
        .register-form { padding: 2rem; }
        .input-group { margin-bottom: 1.5rem; position: relative; }
        .input-group label {
            display: block; font-size: 0.85rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.8px;
            color: #e0b282; margin-bottom: 0.5rem; margin-left: 0.25rem;
        }
        .input-group i {
            position: absolute; left: 1rem; top: 2.5rem;
            color: #b57c48; font-size: 1.2rem; pointer-events: none;
        }
        .input-group input, .input-group select {
            width: 100%;
            background: #1e1812;
            border: 1.5px solid #36281d;
            border-radius: 1.5rem;
            padding: 0.9rem 1rem 0.9rem 2.8rem;
            font-size: 1rem; font-weight: 500;
            color: #f7ede3;
            font-family: 'Inter', sans-serif;
            transition: all 0.25s ease; outline: none;
            appearance: none;
        }
        .input-group input:focus, .input-group select:focus {
            border-color: #e06c2e;
            background: #221b14;
            box-shadow: 0 0 0 3px rgba(224,108,46,0.2);
        }
        .input-group input::placeholder { color: #7e6242; font-size: 0.9rem; }
        .input-group select option { background: #1e1812; color: #f2e0cf; }
        .row-2cols { display: flex; gap: 1rem; flex-wrap: wrap; }
        .row-2cols .input-group { flex: 1; min-width: 120px; }
        .agreement { display: flex; align-items: center; gap: 0.75rem; margin: 1.8rem 0 1.5rem; }
        .agreement input { width: 1.2rem; height: 1.2rem; accent-color: #e06c2e; cursor: pointer; }
        .agreement label { color: #dbba95; font-size: 0.85rem; font-weight: 500; }
        .agreement a { color: #e06c2e; text-decoration: none; font-weight: 600; border-bottom: 1px dotted #e06c2e; }
        .btn-register {
            width: 100%;
            background: linear-gradient(95deg, #b3511f, #e06c2e);
            border: none; padding: 1rem; border-radius: 3rem;
            font-size: 1.1rem; font-weight: 700; color: #1f140c;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 10px;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 6px 14px rgba(0,0,0,0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-register:hover {
            background: linear-gradient(95deg, #c55f24, #f07a38);
            transform: scale(1.01);
            box-shadow: 0 10px 20px -5px rgba(224,108,46,0.5);
        }
        .login-prompt {
            text-align: center; margin-top: 1.8rem; padding-top: 0.5rem;
            border-top: 1px solid #2e241d; color: #aa8b6b; font-size: 0.9rem;
        }
        .login-prompt a { color: #e06c2e; font-weight: 600; text-decoration: none; margin-left: 0.3rem; }
        .back-home {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: rgba(224,108,46,0.12);
            border-radius: 3rem; padding: 0.6rem 1.2rem; margin-top: 1rem;
            font-size: 0.85rem; font-weight: 500; color: #e0aa7c;
            text-decoration: none; border: 1px solid rgba(224,108,46,0.3);
            transition: all 0.2s;
        }
        .back-home:hover { background: rgba(224,108,46,0.25); color: #ffbc85; border-color: #e06c2e; }
        .error-box {
            background: #2a1008;
            border-left: 4px solid #e06c2e;
            color: #ffd0a0;
            padding: 0.8rem 1.2rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .footer {
            text-align: center; padding: 2rem; margin-top: 2rem;
            border-top: 1px solid rgba(255,140,0,0.2);
            color: #aa8b6b; width: 100%; max-width: 520px;
        }
        @keyframes fadeSlide {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 550px) {
            .register-container { border-radius: 1.5rem; }
            .register-form { padding: 1.5rem; }
            .form-header h1 { font-size: 1.7rem; }
            .row-2cols { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="form-header">
        <div class="icon-leaf"><i class="fas fa-leaf"></i></div>
        <h1>Créer un compte</h1>
        <p>Rejoignez l'expérience · Ambiance chaleureuse et authentique</p>
    </div>

    <div class="register-form">

        <?php if ($error): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-triangle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form action="inscription.php" method="POST">
            <div class="row-2cols">
                <div class="input-group">
                    <label for="firstName">Prénom</label>
                    <i class="fas fa-user"></i>
                    <input type="text" id="firstName" name="firstName"
                           value="<?= htmlspecialchars($_POST['firstName'] ?? '') ?>"
                           placeholder="Amine" required>
                </div>
                <div class="input-group">
                    <label for="lastName">Nom</label>
                    <i class="fas fa-user-tag"></i>
                    <input type="text" id="lastName" name="lastName"
                           value="<?= htmlspecialchars($_POST['lastName'] ?? '') ?>"
                           placeholder="Benali" required>
                </div>
            </div>

            <div class="input-group">
                <label for="email">Adresse email</label>
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="contact@exemple.com" required>
            </div>

            <div class="input-group">
                <label for="phone">Numéro de téléphone (Algérie)</label>
                <i class="fas fa-phone"></i>
                <input type="tel" id="phone" name="phone"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                       placeholder="+213 XXX XX XX XX" required>
                <small style="color:#aa8b6b;font-size:0.7rem;margin-top:0.3rem;display:block;margin-left:0.5rem;">
                    📱 Exemple: +213 555 12 34 56
                </small>
            </div>

            <div class="input-group">
                <label for="password">Mot de passe</label>
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="input-group">
                <label for="confirmPwd">Confirmer mot de passe</label>
                <i class="fas fa-check-circle"></i>
                <input type="password" id="confirmPwd" name="confirmPwd"
                       placeholder="Confirmez votre mot de passe" required>
            </div>

            <div class="input-group">
                <label for="wilaya">Wilaya de livraison</label>
                <i class="fas fa-map-marker-alt"></i>
                <select id="wilaya" name="wilaya" required>
                    <option value="">Sélectionnez votre wilaya</option>
                    <?php
                    $wilayas = ["Alger","Oran","Constantine","Annaba","Blida","Tizi Ouzou",
                        "Béjaïa","Sétif","Djelfa","Biskra","Tlemcen","Médéa","Boumerdès",
                        "Tipaza","Chlef","Relizane","Mostaganem","Mascara","Saïda",
                        "Sidi Bel Abbès","Tiaret","Tissemsilt","Aïn Defla","Naâma",
                        "Laghouat","Ghardaïa","El Oued","Ouargla","Illizi","Tamanrasset",
                        "Adrar","Béchar","Tindouf","El Tarf","Guelma","Souk Ahras",
                        "Tébessa","Khenchela","Batna","Oum El Bouaghi",
                        "Bordj Bou Arréridj","Mila","Jijel","Skikda"];
                    foreach ($wilayas as $w):
                        $selected = (($_POST['wilaya'] ?? '') === $w) ? 'selected' : '';
                    ?>
                        <option value="<?= $w ?>" <?= $selected ?>><?= $w ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="agreement">
                <input type="checkbox" id="termsCheckbox" name="terms" required>
                <label for="termsCheckbox">
                    J'accepte les <a href="#">conditions générales</a> et la politique de confidentialité.
                </label>
            </div>

            <button type="submit" class="btn-register">
                <span>S'inscrire</span> <i class="fas fa-arrow-right"></i>
            </button>

            <div class="login-prompt">
                Vous avez déjà un compte ?
                <a href="index.php">Connectez-vous</a>
            </div>

            <div style="margin-top:1rem;text-align:center;">
                <a href="index.php" class="back-home">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
            </div>
        </form>
    </div>
</div>

<footer class="footer">
    <p>© 2026 Œil Trompé - Pâtisserie Illusion | Tous droits réservés</p>
</footer>

</body>
</html>