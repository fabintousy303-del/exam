<?php
session_start();
require_once __DIR__ . '/../config/Database.php';

if ($_POST) {
    $db = (new Database())->getConnection();

    $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        echo "Erreur : email ou mot de passe incorrect.";
    }
}
?>

<h2>Connexion</h2>
<form method="post">
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Mot de passe" required><br><br>
    <button>Connexion</button>
</form>

<p><a href="register.php">Créer un compte</a></p>
