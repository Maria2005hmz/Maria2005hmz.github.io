<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$first_name = $_SESSION['first_name'] ?? 'Cher';
$last_name = $_SESSION['last_name'] ?? 'Client';
$email = $_SESSION['email'] ?? 'client@example.com';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Inscription confirmée | Œil Trompé</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0c0a05;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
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
        .confirm-container {
            max-width: 550px; width: 100%;
            background: #14100b;
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.9), 0 0 0 1px rgba(224,108,46,0.2);
            overflow: hidden;
            animation: fadeSlideUp 0.6s ease-out;
            text-align: center;
        }
        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .confirm-header {
            background: linear-gradient(135deg, #1f170f 0%, #0f0c07 100%);
            padding: 2rem;
            border-bottom: 3px solid #e06c2e;
        }
        .success-icon { font-size: 4rem; color: #e06c2e; margin-bottom: 1rem; animation: pulse 0.5s ease-in-out; }
        @keyframes pulse {
            0% { transform: scale(0.8); opacity: 0; }
            80% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .confirm-header h1 {
            font-size: 2rem; font-weight: 700;
            background: linear-gradient(135deg, #f09b5a, #e06c2e);
            background-clip: text; -webkit-background-clip: text; color: transparent;
        }
        .confirm-header p { color: #c8aa7a; font-size: 0.95rem; }
        .confirm-body { padding: 2rem; }
        .user-card {
            background: #1e1812;
            border-radius: 1.5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid #36281d;
        }
        .user-card h3 { color: #e0b282; font-size: 0.9rem; letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase; }
        .user-detail { display: flex; align-items: center; justify-content: space-between; padding: 0.8rem 0; border-bottom: 1px dashed #2e241d; }
        .user-detail:last-child { border-bottom: none; }
        .user-detail .label { color: #aa8b6b; font-weight: 500; }
        .user-detail .value { color: #f7ede3; font-weight: 600; }
        .welcome-message {
            background: rgba(224,108,46,0.15);
            border-radius: 1rem;
            padding: 1.2rem;
            margin: 1.5rem 0;
        }
        .welcome-message p { color: #dbba95; font-size: 1rem; line-height: 1.5; }
        .welcome-message i { color: #e06c2e; margin-right: 0.5rem; }
        .btn-group { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 1rem; }
        .btn-primary {
            background: linear-gradient(95deg, #b3511f, #e06c2e);
            border: none; padding: 0.9rem 2rem; border-radius: 3rem;
            font-size: 1rem; font-weight: 700; color: #1f140c;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.5rem;
            transition: all 0.2s;
        }
        .btn-primary:hover { transform: scale(1.02); background: linear-gradient(95deg, #c55f24, #f07a38); }
        .footer {
            text-align: center; padding: 2rem; margin-top: 3rem;
            border-top: 1px solid rgba(255,140,0,0.2);
            color: #aa8b6b; width: 100%; max-width: 550px;
        }
        @media (max-width: 550px) {
            .confirm-container { border-radius: 1.5rem; }
            .confirm-body { padding: 1.5rem; }
            .btn-group { flex-direction: column; }
            .btn-primary { justify-content: center; }
            .footer { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="confirm-container">
    <div class="confirm-header">
        <div class="success-icon"><i class="fas fa-check-circle"></i></div>
        <h1>Inscription confirmée !</h1>
        <p>Votre compte a été créé avec succès</p>
    </div>

    <div class="confirm-body">
        <div class="user-card">
            <h3><i class="fas fa-user"></i> Vos informations</h3>
            <div class="user-detail">
                <span class="label">Prénom</span>
                <span class="value"><?= htmlspecialchars($first_name) ?></span>
            </div>
            <div class="user-detail">
                <span class="label">Nom</span>
                <span class="value"><?= htmlspecialchars($last_name) ?></span>
            </div>
            <div class="user-detail">
                <span class="label">Email</span>
                <span class="value"><?= htmlspecialchars($email) ?></span>
            </div>
        </div>

        <div class="welcome-message">
            <p><i class="fas fa-leaf"></i> Bienvenue dans notre famille Œil Trompé !</p>
            <p style="font-size: 0.9rem; margin-top: 0.5rem;">Préparez-vous à être surpris par nos créations uniques.</p>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn-primary">
                <i class="fas fa-home"></i> Retour à l'accueil
            </a>
        </div>
    </div>
</div>

<footer class="footer">
    <p>© 2025 Œil Trompé - Pâtisserie Illusion | Tous droits réservés</p>
</footer>

</body>
</html>