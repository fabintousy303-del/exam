<?php
require_once __DIR__ . '/../config.php';
$db = (new Database())->getConnection();
echo "Connexion OK";
