<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "config.php";

$sql = $pdo->query("SELECT * FROM produtos");
$produtos = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($produtos);
