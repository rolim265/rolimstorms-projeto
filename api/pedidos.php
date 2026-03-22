<?php
require "config.php";

$stmt = $pdo->prepare("SELECT * FROM pedidos ORDER BY id DESC");
$stmt->execute();

$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json");
echo json_encode($pedidos);
