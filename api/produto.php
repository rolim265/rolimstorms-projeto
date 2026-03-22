<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo json_encode(["erro" => "ID inválido"]);
    exit;
}

$sql = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$sql->execute([$id]);
$produto = $sql->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    echo json_encode(["erro" => "Produto não encontrado"]);
    exit;
}

echo json_encode($produto);
