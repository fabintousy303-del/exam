<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>
<h1>Tableau de bord Admin</h1>

<p>Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?> !</p>

<h2>Navigation rapide</h2>
<ul>
    <li><a href="categories/index.php">Gérer les catégories</a></li>
    <li><a href="produits/index.php">Gérer les produits</a></li>
    <li><a href="../logout.php">Déconnexion</a></li>
</ul>
</body>
</html>
