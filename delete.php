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
$stmt = $db->prepare("SELECT COUNT(*) FROM produits WHERE categorie_id = ?");
$stmt->execute([$id]);
$produitsCount = $stmt->fetchColumn();

if ($produitsCount > 0) {
    echo "Impossible de supprimer : cette catégorie contient des produits.";
    echo '<p><a href="index.php">Retour</a></p>';
    exit;
}


$stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
