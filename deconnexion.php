// Déconnexion
if (isset($_GET['logout'])) {
    session_start();
    $message = "🔓 Vous avez été déconnecté avec succès !";
    session_destroy();
    session_start(); // Redémarre une nouvelle session
    $_SESSION['success_msg'] = $message;
    header("Location: index.php");
    exit;
}