<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Painel Admin | RolimStorms</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111;
            color: #fff;
            padding: 40px;
        }

        h1 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #333;
        }

        th {
            background: #222;
            text-align: left;
        }

        tr:hover {
            background: #1e1e1e;
        }

        a {
            color: #7b4dff;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h1>Painel Administrativo</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Email</th>
                <th>Total</th>
                <th>Status</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody id="listaPedidos"></tbody>
    </table>

    <script>
        fetch("../api/pedidos.php")
            .then(res => res.json())
            .then(pedidos => {
                const tbody = document.getElementById("listaPedidos");

                if (pedidos.length === 0) {
                    tbody.innerHTML = "<tr><td colspan='6'>Nenhum pedido encontrado</td></tr>";
                    return;
                }

                pedidos.forEach(p => {
                    tbody.innerHTML += `
                        <tr>
                            <td>
                                <a href="pedido.php?id=${p.id}">
                                    #${p.id}
                                </a>
                            </td>
                            <td>${p.nome}</td>
                            <td>${p.email}</td>
                            <td>R$ ${Number(p.total).toFixed(2)}</td>
                            <td>${p.status}</td>
                            <td>${p.data ?? "-"}</td>
                        </tr>
                    `;
                });
            })
            .catch(err => {
                console.error(err);
                alert("Erro ao carregar pedidos");
            });
    </script>

</body>

</html>
