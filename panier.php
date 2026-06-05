<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Augmenter quantité
if (isset($_GET['increase'])) {
    $cart_id = intval($_GET['increase']);
    $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    header("Location: panier.php");
    exit;
}

// Diminuer quantité
if (isset($_GET['decrease'])) {
    $cart_id = intval($_GET['decrease']);
    $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity - 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    
    // Supprimer si quantité = 0
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND quantity <= 0");
    $stmt->execute([$cart_id]);
    header("Location: panier.php");
    exit;
}

// Supprimer un article
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    header("Location: panier.php");
    exit;
}

// Vider tout le panier
if (isset($_GET['clear'])) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: panier.php");
    exit;
}

// Récupérer le panier
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

// Calculer le total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['quantity'] * $item['price'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier | Œil Trompé</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 10% 30%, #0a0a0a, #1e130c);
            color: #f5ede0;
            min-height: 100vh;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            border-bottom: 1px solid rgba(255, 140, 0, 0.3);
            flex-wrap: wrap;
        }
        .logo-text {
            font-family: 'Great Vibes', cursive;
            font-size: 2rem;
            font-weight: 500;
            background: linear-gradient(135deg, #ffb347, #ff7e05);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 1px;
        }
        .menu {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        .menu li a {
            text-decoration: none;
            color: #f0e0c0;
            font-weight: 500;
            font-size: 1rem;
            transition: 0.25s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .menu li a i { color: #ff9f3a; }
        .menu li a:hover { color: #ff9f3a; transform: translateY(-2px); }
        .panier-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 126, 5, 0.2);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            text-decoration: none;
            color: #eea300;
            font-weight: 500;
            transition: 0.2s;
        }
        .panier-link:hover { background: rgba(255, 126, 5, 0.4); transform: scale(1.02); }
        .cart-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }
        .cart-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .cart-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ac7426, #ff7e05);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .cart-table {
            background: rgba(30, 20, 12, 0.7);
            backdrop-filter: blur(6px);
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid rgba(255, 140, 0, 0.2);
        }
        .cart-header-row {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr 0.5fr;
            background: rgba(0, 0, 0, 0.5);
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 140, 0, 0.3);
            font-weight: 600;
            color: #ff9f3a;
        }
        .cart-item {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr 0.5fr;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 140, 0, 0.1);
        }
        .quantity {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .qty-btn {
            background: rgba(255, 126, 5, 0.3);
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            color: #ff9f3a;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .qty-btn:hover {
            background: #ff9f3a;
            color: #1e130c;
        }
        .price, .total { font-weight: 600; color: #ff9f3a; }
        .remove-btn {
            background: transparent;
            border: none;
            color: #e06c2e;
            font-size: 1.2rem;
            cursor: pointer;
        }
        .remove-btn:hover { color: #ff0000; transform: scale(1.1); }
        .empty-cart {
            text-align: center;
            padding: 4rem;
            background: rgba(30, 20, 12, 0.7);
            border-radius: 1.5rem;
        }
        .empty-cart i { font-size: 5rem; color: #ff9f3a; margin-bottom: 1rem; }
        .btn-shop {
            background: linear-gradient(95deg, #b3511f, #e06c2e);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 3rem;
            font-weight: 600;
            color: #1f140c;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: 0.2s;
        }
        .btn-shop:hover { transform: scale(1.02); }
        .cart-summary {
            margin-top: 2rem;
            background: rgba(30, 20, 12, 0.7);
            backdrop-filter: blur(6px);
            border-radius: 1.5rem;
            padding: 1.5rem;
            border: 1px solid rgba(255, 140, 0, 0.2);
            text-align: right;
        }
        .summary-line {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
        }
        .summary-line.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ff9f3a;
            border-top: 1px solid rgba(255, 140, 0, 0.3);
            margin-top: 0.5rem;
            padding-top: 1rem;
        }
        .btn-checkout {
            background: linear-gradient(95deg, #ff9f3a, #ff7e05);
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 3rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: #1f140c;
            cursor: pointer;
            margin-top: 1rem;
            transition: 0.2s;
        }
        .btn-checkout:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(255, 126, 5, 0.4); }
        .clear-cart {
            background: transparent;
            border: 1px solid #e06c2e;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            color: #e06c2e;
            cursor: pointer;
            margin-top: 1rem;
            margin-right: 1rem;
        }
        .footer {
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            border-top: 1px solid rgba(255, 140, 0, 0.2);
            color: #aa8b6b;
        }
        @media (max-width: 600px) {
            .cart-header-row { display: none; }
            .cart-item { grid-template-columns: 1fr; gap: 0.8rem; text-align: center; }
            .quantity { justify-content: center; }
            .menu li a span { display: none; }
            .menu li a i { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <!--<div class="logo-text">Œil Trompé</div>--><div class="logo-text" style="cursor: pointer;" onclick="window.location.href='index.php'">Œil Trompé</div>
        <ul class="menu">    
            <li><a href="index.php#Home"><i class="fas fa-home"></i> <span>Accueil</span></a></li>        
            <li><a href="index.php#About"><i class="fas fa-search"></i> <span>À propos</span></a></li>
            <li><a href="index.php#Menu"><i class="fas fa-utensils"></i> <span>Menu</span></a></li>
            <li><a href="index.php#Contact"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
        </ul>
        <a href="panier.php" class="panier-link">
            <i class="fas fa-shopping-cart"></i>
            <span>Mon Panier</span>
            <span id="cartCount" style="background:#ff9f3a; color:#1e130c; border-radius:50%; padding:0 6px; font-size:0.7rem;">0</span>
        </a>
    </nav>

    <div class="cart-container">
        <div class="cart-header">
            <h1><i class="fas fa-shopping-cart"></i> Mon Panier</h1>
            <p>Vos illusions gourmandes vous attendent</p>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <p>Votre panier est vide</p>
                <a href="index.php#Menu" class="btn-shop"><i class="fas fa-utensils"></i> Découvrir nos créations</a>
            </div>
        <?php else: ?>
            <div class="cart-table">
                <div class="cart-header-row">
                    <span>Produit</span>
                    <span>Prix unitaire</span>
                    <span>Quantité</span>
                    <span>Total</span>
                    <span></span>
                </div>
                <?php foreach ($cart_items as $item): ?>
                    <?php $item_total = $item['quantity'] * $item['price']; ?>
                    <div class="cart-item">
                        <div><h3><?= htmlspecialchars($item['product_name']) ?></h3></div>
                        <div class="price"><?= number_format($item['price'], 0) ?> DA</div>
                        <div class="quantity">
                            <a href="panier.php?decrease=<?= $item['id'] ?>" class="qty-btn">-</a>
                            <span><?= $item['quantity'] ?></span>
                            <a href="panier.php?increase=<?= $item['id'] ?>" class="qty-btn">+</a>
                        </div>
                        <div class="total"><?= number_format($item_total, 0) ?> DA</div>
                        <a href="panier.php?remove=<?= $item['id'] ?>" class="remove-btn" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i></a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="cart-summary">
                <div class="summary-line"><span>Sous-total</span><span><?= number_format($total, 0) ?> DA</span></div>
                <div class="summary-line"><span>Livraison</span><span>Gratuite</span></div>
                <div class="summary-line total"><span>Total</span><span><?= number_format($total, 0) ?> DA</span></div>
                <a href="panier.php?clear=1" class="clear-cart" onclick="return confirm('Vider le panier ?')">Vider le panier</a>
                <button class="btn-checkout" onclick="validerCommande()">Valider la commande</button>
            </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p>© 2025 Œil Trompé - Pâtisserie Illusion | Tous droits réservés</p>
    </div>

    <div id="toastMessage" style="position:fixed; bottom:20px; left:50%; transform:translateX(-50%); background:#1e1710; border-left:4px solid #5a9e3e; padding:12px 24px; border-radius:40px; color:#ffd9b5; z-index:9999; font-size:14px; display:none;"></div>

    <script>
        function updateCartCount() {
            fetch('compteur-panier.php')
                .then(response => response.json())
                .then(data => {
                    const el = document.getElementById('cartCount');
                    if (el) el.textContent = data.count || 0;
                });
        }

        function showToast(msg, isError = false) {
            const toast = document.getElementById('toastMessage');
            toast.style.display = 'flex';
            toast.innerHTML = `${isError ? '❌' : '✅'} ${msg}`;
            toast.style.background = isError ? '#2a1a0f' : '#1a2a0f';
            setTimeout(() => { toast.style.display = 'none'; }, 3000);
        }

        /*function validerCommande() {
            const total = <?= $total ?>;
            if (total <= 0) {
                showToast('Votre panier est vide', true);
                return;
            }
            showToast('✅ Commande validée ! Merci !');
            setTimeout(() => { window.location.href = 'index.php'; }, 2000);
        }
        function validerCommande() {
    const total = <?= $total ?>;
    if (total <= 0) {
        showToast('Votre panier est vide', true);
        return;
    }
    
    // Sauvegarder le total pour la page de confirmation
    localStorage.setItem('lastOrderTotal', total);
    
    // Rediriger vers la page de confirmation
    window.location.href = 'commande-confirmee.html';
}


function validerCommande() {
    const total = <?= $total ?>;
    if (total <= 0) {
        showToast('Votre panier est vide', true);
        return;
    }
    
    // Demander confirmation à l'utilisateur
    if (confirm(`✅ Voulez-vous valider votre commande d'un montant total de ${total} DA ?`)) {
        // Sauvegarder le total pour la page de confirmation
        localStorage.setItem('lastOrderTotal', total);
        
        // Vider le panier dans la BDD
        fetch('vider-panier.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        }).catch(err => console.log(err));
        
        showToast('✅ Commande validée ! Redirection...');
        setTimeout(() => { window.location.href = 'commande-confirmee.html'; }, 1000);
    }
}

function validerCommande() {
    const total = <?= $total ?>;
    if (total <= 0) {
        showToast('Votre panier est vide', true);
        return;
    }
    
    if (confirm(`Confirmez-vous votre commande ?\nTotal : ${total} DA`)) {
        // Vider le panier dans la BDD
        fetch('vider-panier.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(() => {
            localStorage.setItem('lastOrderTotal', total);
            window.location.href = 'commande-confirmee.html';
        })
        .catch(() => {
            window.location.href = 'commande-confirmee.html';
        });
    }
}*/
    function validerCommande() {
    const total = <?= $total ?>;
    if (total <= 0) {
        showToast('Votre panier est vide', true);
        return;
    }
    
    if (confirm(`Confirmez-vous votre commande ?\nTotal : ${total} DA`)) {
        fetch('valider-commande.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ total: total })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                localStorage.setItem('lastOrderTotal', total);
                window.location.href = 'commande-confirmee.html';
            } else {
                showToast(data.message || 'Erreur', true);
            }
        });
    }
}
        document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
</body>
</html>