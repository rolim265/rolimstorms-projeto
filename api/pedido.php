<?php
header("Content-Type: application/json");
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO pedidos (nome, email, cpf, endereco, total)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $data['nome'],
        $data['email'],
        $data['cpf'],
        $data['endereco'],
        $data['total']
    ]);

    $pedidoId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare("
        INSERT INTO pedido_itens
        (pedido_id, produto_id, nome, tamanho, qtd, valor)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($data['itens'] as $item) {
        $itemStmt->execute([
            $pedidoId,
            $item['id'],
            $item['nome'],
            $item['tamanho'],
            $item['qtd'],
            $item['valor']
        ]);
    }

    $pdo->commit();

    echo json_encode([
        "sucesso" => true,
        "pedido_id" => $pedidoId
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["erro" => "Erro ao salvar pedido"]);
}
