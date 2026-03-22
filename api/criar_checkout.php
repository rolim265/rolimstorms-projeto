<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$pedido_id = $data["pedido_id"];
$total = $data["total"];

$access_token = $MP_ACCESS_TOKEN;

$body = [
    "items" => [
        [
            "title" => "Pedido #$pedido_id - RolimStorms",
            "quantity" => 1,
            "currency_id" => "BRL",
            "unit_price" => (float)$total
        ]
    ],
    "external_reference" => $pedido_id,
    "notification_url" => "https://SEUSITE.com/api/webhook.php",
    "back_urls" => [
        "success" => "https://SEUSITE.com/sucesso.html",
        "failure" => "https://SEUSITE.com/erro.html",
        "pending" => "https://SEUSITE.com/pendente.html"
    ],
    "auto_return" => "approved"
];

$ch = curl_init("https://api.mercadopago.com/checkout/preferences");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

echo json_encode([
    "link" => $result["init_point"]
]);
