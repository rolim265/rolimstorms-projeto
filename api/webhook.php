<?php
require "config.php";

$access_token = $MP_ACCESS_TOKEN;

$topic = $_GET["topic"] ?? null;
$id = $_GET["id"] ?? null;

if ($topic !== "payment") {
    http_response_code(200);
    exit;
}

$ch = curl_init("https://api.mercadopago.com/v1/payments/$id");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$payment = json_decode($response, true);

$status = $payment["status"];
$pedido_id = $payment["external_reference"];

if ($status === "approved") {
    $stmt = $pdo->prepare("
        UPDATE pedidos 
        SET status = 'pago'
        WHERE id = ?
    ");
    $stmt->execute([$pedido_id]);
}

http_response_code(200);
