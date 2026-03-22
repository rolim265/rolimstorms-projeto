<?php
require "../api/config.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Pedido inválido");
}

/* ATUALIZA STATUS */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novoStatus = $_POST['status'];

    $update = $pdo->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
    $update->execute([$novoStatus, $id]);

    header("Location: pedido.php?id=" . $id);
    exit;
}

/* BUSCA PEDIDO */
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Pedido não encontrado");
}

/* BUSCA ITENS */
$stmtItens = $pdo->prepare("SELECT * FROM pedido_itens WHERE pedido_id = ?");
$stmtItens->execute([$id]);
$itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Pedido #<?= $pedido['id'] ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            background: #111;
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .box {
            background: #1a1a1a;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #333;
        }

        th {
            background: #222;
            text-align: left;
        }

        select,
        button {
            padding: 10px;
            border-radius: 6px;
            border: none;
        }

        button {
            background: #7b4dff;
            color: white;
            cursor: pointer;
        }

        a {
            color: #7b4dff;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <a href="painel.php">← Voltar para o painel</a>

    <h1>Pedido #<?= $pedido['id'] ?></h1>

    <div class="box">
        <h3>Dados do Cliente</h3>
        <p><b>Nome:</b> <?= $pedido['nome'] ?></p>
        <p><b>Email:</b> <?= $pedido['email'] ?></p>
        <p><b>CPF:</b> <?= $pedido['cpf'] ?></p>
        <p><b>Endereço:</b> <?= $pedido['endereco'] ?></p>
        <p><b>Total:</b> R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
    </div>

    <div class="box">
        <h3>Status do Pedido (PIX Manual)</h3>

        <form method="POST">
            <select name="status">
                <option <?= $pedido['status'] == "Aguardando" ? "selected" : "" ?>>Aguardando</option>
                <option <?= $pedido['status'] == "Pago" ? "selected" : "" ?>>Pago</option>
                <option <?= $pedido['status'] == "Enviado" ? "selected" : "" ?>>Enviado</option>
                <option <?= $pedido['status'] == "Cancelado" ? "selected" : "" ?>>Cancelado</option>
            </select>

            <button type="submit">Atualizar Status</button>
        </form>
    </div>

    <div class="box">
        <h3>Itens do Pedido</h3>

        <table>
            <tr>
                <th>Produto</th>
                <th>Tamanho</th>
                <th>Quantidade</th>
                <th>Valor</th>
            </tr>

            <?php foreach ($itens as $i): ?>
                <tr>
                    <td><?= $i['nome'] ?></td>
                    <td><?= $i['tamanho'] ?></td>
                    <td><?= $i['qtd'] ?></td>
                    <td>R$ <?= number_format($i['valor'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>

</html>
