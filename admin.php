<?php
include 'db.php';

// Lógica para Deletar
if (isset($_GET['delete'])) {
    deletarProduto($pdo, $_GET['delete']);
    header("Location: admin.php");
}

// Lógica para Adicionar
if ($_POST) {
    adicionarProduto($pdo, $_POST['nome'], $_POST['preco'], $_POST['descricao'], 'default.jpg');
    header("Location: admin.php");
}

$meusProdutos = getProdutos($pdo);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Admin - Confeitaria</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            padding-top: 100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .btn-del {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body class="container">
    <h2>Gerenciar Produtos</h2>

    <form method="POST" style="background: #f4f4f4; padding: 20px; border-radius: 10px;">
        <input type="text" name="nome" placeholder="Nome do Doce" required>
        <input type="text" name="preco" placeholder="Preço (ex: R$ 50,00)" required>
        <textarea name="descricao" placeholder="Descrição"></textarea>
        <button type="submit" class="cta-button">Adicionar Produto</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($meusProdutos as $p): ?>
                <tr>
                    <td>
                        <?php echo $p['nome']; ?>
                    </td>
                    <td>
                        <?php echo $p['preco']; ?>
                    </td>
                    <td><a href="?delete=<?php echo $p['id']; ?>" class="btn-del">Excluir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>