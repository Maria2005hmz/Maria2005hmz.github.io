<?php
session_start();
require_once 'config.php';

$loginError = '';

// Déconnexion
if (isset($_GET['logout'])) {
    $message = "🔓 Vous avez été déconnecté avec succès !";
    session_destroy();
    session_start(); // Redémarre une nouvelle session
    $_SESSION['success_msg'] = $message;
    header("Location: index.php");
    exit;
}

// Connexion via le form footer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

   if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name']  = $user['last_name'];
    $_SESSION['email']      = $user['email'];
    $_SESSION['success_msg'] = "✅ Connexion réussie ! Bonjour " . $user['first_name'] . " !";
    header("Location: index.php");
    exit;
    } else {
        $loginError = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Œil trompé | Pâtisserie illusion</title>
  <link rel="stylesheet" href="index.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Great+Vibes&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    .algeria-badge {
        background: rgba(255,204,51,0.15);
        border: 1px solid #ffcc33;
        padding: 0.3rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.7rem;
        color: #ffcc33;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        margin-left: 0.5rem;
    }
  </style>
</head>
<body>

<!-- Message flash (connexion/déconnexion) -->
<?php if (isset($_SESSION['success_msg'])): ?>
    <div id="flashMessage" style="position:fixed; bottom:20px; left:50%; transform:translateX(-50%); background:#1e1710; border-left:4px solid #5a9e3e; padding:12px 24px; border-radius:40px; color:#ffd9b5; z-index:9999; font-size:14px;">
        <?= htmlspecialchars($_SESSION['success_msg']) ?>
        <?php unset($_SESSION['success_msg']); ?>
    </div>
    <script>
        setTimeout(() => {
            const msg = document.getElementById('flashMessage');
            if (msg) msg.style.display = 'none';
        }, 3000);
    </script>
<?php endif; ?>



  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo-text">Œil Trompé</div>
    <ul class="menu">
      <li><a href="#Home"><i class="fas fa-home"></i> <span>Accueil</span></a></li>
      <li><a href="#About"><i class="fas fa-search"></i> <span>À propos</span></a></li>
      <li><a href="#Menu"><i class="fas fa-utensils"></i> <span>Menu</span></a></li>
      <li><a href="#Contact"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
    </ul>
    <div class="panier">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="panier.php" class="panier-link">
          <i class="fas fa-shopping-cart"></i>
          <span>Mon Panier</span>
          <span id="cartCount" style="background:#ff9f3a;color:#1e130c;border-radius:50%;padding:0 6px;font-size:0.7rem;margin-left:5px;">0</span>
        </a>
      <?php endif; ?>
      <div class="algeria-badge">
        <i class="fas fa-map-marker-alt"></i> 🇩🇿 Livraison Algérie
      </div>
      <?php if (isset($_SESSION['user_id'])): ?>
        <div class="user-info" style="display:flex;align-items:center;gap:0.5rem;">
          <i class="fas fa-user-circle" style="color:#e06c2e;"></i>
          <span style="color:#f0c080;font-weight:600;"><?= htmlspecialchars($_SESSION['first_name']) ?></span>
          <a href="index.php?logout=1" style="color:#e06c2e;font-size:0.85rem;margin-left:0.3rem;" title="Déconnexion">
            <i class="fas fa-sign-out-alt"></i>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </nav>

  <!-- Section Home -->
  <section id="Home" class="image-texte">
    <div class="image">
      <img src="image/pistachenew.jpg" alt="Dessert illusion pistache" class="responsive-img">
    </div>
    <div class="texte">
      <h2>Le trompe-l'œil qui nourrit l'œil et inspire le goût.</h2>
      <p>Bienvenue dans notre paradis de l'illusion, où un simple croc suffit à éveiller l'imaginaire.</p>
    </div>
  </section>

  <!-- Section About -->
  <section id="About" class="section-double">
    <div class="texte-gauche">
      <h2>About us</h2>
      <h3>Why choose us?</h3>
      <p>Bienvenue dans notre univers créatif, où chaque illusion visuelle est pensée pour émerveiller et surprendre.
        Nous croyons que l'art ne doit pas seulement être vu — il doit être ressenti, vécu, partagé.
        Avec passion et simplicité, nous transformons les petits détails en grandes émotions.</p>
    </div>
    <div class="image-droite">
      <img src="image/noir et blanc.jpg" alt="Création illusion dessert">
    </div>
  </section>

  <!-- Section Menu -->
  <section id="Menu" class="Catégorie">
    <h1>Notre Menu</h1>
    <h2>L'illusion à chaque bouchée</h2>
    <h3>Nos fruits</h3>

    <div class="catégoriefruit">
      <div class="fruit-item"><img src="image/blueberry.png" alt="Myrtille"><h3>Myrtille</h3><p class="prix">500 DA</p><button onclick="addToPanier('Myrtille',1,500)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/fraise.jpg" alt="Fraise"><h3>Fraise</h3><p class="prix">530 DA</p><button onclick="addToPanier('Fraise',1,530)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/mangue.jpg" alt="Mangue"><h3>Mangue</h3><p class="prix">600 DA</p><button onclick="addToPanier('Mangue',1,600)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/fig dessert.jpg" alt="Figue"><h3>Figue</h3><p class="prix">450 DA</p><button onclick="addToPanier('Figue',1,450)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/pupilles.jpg" alt="Pupilles"><h3>Pupilles</h3><p class="prix">450 DA</p><button onclick="addToPanier('Pupilles',1,450)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/poreverte.jpg" alt="Poire Verte"><h3>Poire Verte</h3><p class="prix">400 DA</p><button onclick="addToPanier('Poire Verte',1,400)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/peche.jpg" alt="Pêche"><h3>Pêche</h3><p class="prix">500 DA</p><button onclick="addToPanier('Pêche',1,500)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/nos creations3.png" alt="Avocat"><h3>Avocat</h3><p class="prix">850 DA</p><button onclick="addToPanier('Avocat',1,850)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/clémentine.jpg" alt="Clémentine"><h3>Clémentine</h3><p class="prix">500 DA</p><button onclick="addToPanier('Clémentine',1,500)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/la peche.jpg" alt="Pêche douce"><h3>Pêche Douce</h3><p class="prix">490 DA</p><button onclick="addToPanier('Pêche Douce',1,490)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/poire1.jpg" alt="Poire Jaune"><h3>Poire Jaune</h3><p class="prix">400 DA</p><button onclick="addToPanier('Poire Jaune',1,400)">Commander</button><div class="stars">★★★★☆</div></div>
<div class="fruit-item"><img src="image/pommerouge2.jpg" alt="Pomme Rouge"><h3>Pomme Rouge</h3><p class="prix">450 DA</p><button onclick="addToPanier('Pomme Rouge',1,450)">Commander</button><div class="stars">★★★★☆</div></div>
    </div>

    <h3>🌰 Nos créations signature</h3>
    <div class="catégoriesecs">
        <div class="fruit-item"><img src="image/tiramisu.png" alt="Tiramisu"><h3>Tiramisou</h3><p class="prix">800 DA</p><button onclick="addToPanier('Tiramisou',1,800)">Commander</button><div class="stars">★★★★☆</div></div>
        <div class="fruit-item"><img src="image/tiramisupng.png" alt="Trompe-l'œil"><h3>Tiramisou</h3><p class="prix">800 DA</p><button onclick="addToPanier('Tiramisou',1,800)">Commander</button><div class="stars">★★★★☆</div></div>
        <div class="fruit-item"><img src="image/irena.jpg" alt="Irena"><h3>Irena</h3><p class="prix">800 DA</p><button onclick="addToPanier('Irena',1,800)">Commander</button><div class="stars">★★★★☆</div></div>
        <div class="fruit-item"><img src="image/pistache2.jpg" alt="Pistache"><h3>Pistache Folie</h3><p class="prix">900 DA</p><button onclick="addToPanier('Pistache Folie',1,900)">Commander</button><div class="stars">★★★★☆</div></div>
        <div class="fruit-item"><img src="image/noix.jpg" alt="Noix"><h3>Noix de Coco</h3><p class="prix">850 DA</p><button onclick="addToPanier('Noix de Coco',1,850)">Commander</button><div class="stars">★★★★☆</div></div>
        <div class="fruit-item"><img src="image/ferrerro.jpg" alt="Ferrero"><h3>Ferrero rochet</h3><p class="prix">1000 DA</p><button onclick="addToPanier('Ferrero rochet',1,1000)">Commander</button><div class="stars">★★★★☆</div></div> 
        <div class="fruit-item"><img src="image/pistachenew.jpg" alt="Pistache Coco"><h3>Pistache Royal</h3><p class="prix">1000 DA</p><button onclick="addToPanier('Pistache Royal',1,1000)">Commander</button><div class="stars">★★★★☆</div></div>
        <div class="fruit-item"><img src="image/tiramisu.png" alt="Délice"><h3>Délice Voilé</h3><p class="prix">800 DA</p><button onclick="addToPanier('Délice Voilé',1,800)">Commander</button><div class="stars">★★★★☆</div></div>
    </div>
  </section>

  <!-- Ambiance -->
  <section class="ambiance">
    <h2>L'ambiance en images</h2>
    <p>Un lieu où chaque reflet, chaque ombre, chaque détail raconte une histoire.<br>Entre illusion et émotion.</p>
    <div class="galerie-ambiance">
      <img src="image/restaurant2.png" alt="Ambiance chaleureuse">
      <img src="image/restaurant1trompeloiel.jpg" alt="Ambiance trompe-l'œil">
      <img src="image/restau3.jpg" alt="Salle artistique">
      <img src="image/111.png" alt="Ambiance artistique">
    </div>
  </section>

  <!-- Contact + Footer -->
  <section id="Contact">
    <footer class="contact-footer">
      <div class="left-side">
        <h2>Pâtisserie <span class="highlight">Œil Trompé</span></h2>
        <h4 class="accueil">
          Bienvenue dans notre monde sucré<br>
          <em>Poussez la porte… et laissez-vous tromper avec délice.</em>
        </h4>
        <h3>
          📍 Rue Didouche Mourad, Alger<br>
          🕒 Ouvert tous les jours de 9h à minuit.<br>
          📞 +213 555 12 34 56<br>
          📧 contact@illusion-desserts.com
        </h3>
      </div>

      <div class="center-side">
        <div class="container">
          <div class="login-box">
            <?php if (isset($_SESSION['user_id'])): ?>
              <div style="text-align:center;padding:2rem;">
                <i class="fas fa-user-circle" style="font-size:3rem;color:#e06c2e;margin-bottom:1rem;display:block;"></i>
                <p style="color:#f0c080;font-size:1.1rem;font-weight:600;margin-bottom:0.5rem;">
                  Bonjour, <?= htmlspecialchars($_SESSION['first_name']) ?> !
                </p>
                <p style="color:#aa8b6b;font-size:0.85rem;margin-bottom:1.5rem;">
                  <?= htmlspecialchars($_SESSION['email']) ?>
                </p>

               <a href="index.php?logout=1" style="color:#e06c2e;font-size:0.85rem;text-decoration:none;">
                🔓 Se déconnecter</a>

              </div>
            <?php else: ?>
              <form class="form" action="index.php" method="POST">
                <input type="hidden" name="login_submit" value="1">
                <div class="logo"></div>
                <span class="header">Bienvenue</span>
                <?php if ($loginError): ?>
                  <p style="color:#ff9060;font-size:0.85rem;text-align:center;margin-bottom:0.5rem;">
                    ❌ <?= htmlspecialchars($loginError) ?>
                  </p>
                <?php endif; ?>
                <input type="email" name="email" placeholder="Email" class="input" required>
                <input type="password" name="password" placeholder="Mot de passe" class="input" required>
                <button type="submit" class="button sign-in">Se connecter</button>
                <p class="footer">Pas encore de compte ?
                  <a href="inscription.php" class="link">Inscription</a><br>
                  <a href="forgot-pass.html" class="link">Mot de passe oublié ?</a>
                </p>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="right-side">
        <img src="image/oiel trompé.png" alt="Logo Œil trompé">
      </div>
    </footer>
  </section>

  <div id="toastMessage" style="display:none;" class="toast-msg"></div>

  <footer class="footer">
    <p>© 2026 Œil Trompé - Pâtisserie Illusion | Tous droits réservés</p>
  </footer>
<script>
    const IS_CONNECTED = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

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

    window.addToPanier = function(nom, quantite, prix) {
        if (!IS_CONNECTED) {
            showToast('Veuillez vous connecter pour commander', true);
            return;
        }
        
        fetch('ajouter_panier.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_name=' + encodeURIComponent(nom) + '&quantity=' + quantite + '&price=' + prix
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(`${nom} ajouté au panier !`);
                updateCartCount();
            } else {
                showToast(data.message || 'Erreur', true);
            }
        });
    };

    document.addEventListener('DOMContentLoaded', updateCartCount);
</script>
</body>
</html>