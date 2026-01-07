<?php
require_once __DIR__ . '/../config/Database.php';

if ($_POST) {
    $db = (new Database())->getConnection();

    $stmt = $db->prepare(
        "INSERT INTO utilisateurs (username, email, password) VALUES (?, ?, ?)"
    );

    $passwordHash = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt->execute([
        $_POST['username'],
        $_POST['email'],
        $passwordHash
    ]);

    echo "Compte créé ! <a href='login.php'>Connectez-vous</a>";
}
?>

<h2>Inscription</h2>
<form method="post">
    <input name="username" placeholder="Nom d'utilisateur" required><br><br>
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Mot de passe" required><br><br>
    <button>Inscription</button>
</form>
