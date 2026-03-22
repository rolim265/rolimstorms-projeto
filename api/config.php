<?php
$host = "localhost";
$db   = "rolimstorms";
$user = "root";
$pass = "";

$MP_ACCESS_TOKEN = "APP_USR-5125942918994168-121518-b212d0bd204b5d1cf4dccd440184db52-3069409682";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["erro" => "Falha na conexão"]);
    exit;
}
