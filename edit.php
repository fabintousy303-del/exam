<?php
session_start();
require_once __DIR__ . '/../../../config/Database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$db = (new Database())->getConnection();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cat) {
    echo "Catégorie non trouvée.";
    exit;
}

if ($_POST && isset($_POST['name'])) {
    $stmt = $db->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['description'], $id]);
    header("Location: index.php");
    exit;
}
?>

<h2>Modifier la catégorie</h2>

<form method="post">
    <input name="name" value="<?= htmlspecialchars($cat['name']) ?>" required><br><br>
    <input name="description" value="<?= htmlspecialchars($cat['description']) ?>"><br><br>
    <button>Modifier</button>
</form>

<p><a href="index.php">Retour</a></p>
