<?php
session_start();
require_once __DIR__ . '/../../../config/Database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$db = (new Database())->getConnection();

if ($_POST && isset($_POST['name'])) {
    $stmt = $db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$_POST['name'], $_POST['description']]);
    header("Location: index.php");
    exit;
}

$categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Gestion des Catégories</h2>
<form method="post">
    <input name="name" placeholder="Nom de la catégorie" required>
    <input name="description" placeholder="Description">
    <button>Ajouter</button>
</form>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars($cat['id']) ?></td>
            <td><?= htmlspecialchars($cat['name']) ?></td>
            <td><?= htmlspecialchars($cat['description']) ?></td>
            <td>
                <a href="edit.php?id=<?= $cat['id'] ?>">Modifier</a> |
                <a href="delete.php?id=<?= $cat['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p><a href="../dashboard.php">Retour au Dashboard</a></p>
