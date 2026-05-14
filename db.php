<?php
$host = 'localhost';
$db = 'confeitaria';
$user = 'root';
$pass = ''; // ajuste conforme seu ambiente

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}

// Funções do CRUD
function getProdutos($pdo)
{
    return $pdo->query("SELECT * FROM produtos")->fetchAll(PDO::FETCH_ASSOC);
}

function adicionarProduto($pdo, $nome, $preco, $desc, $img)
{
    $sql = "INSERT INTO produtos (nome, preco, descricao, imagem) VALUES (?, ?, ?, ?)";
    return $pdo->prepare($sql)->execute([$nome, $preco, $desc, $img]);
}

function deletarProduto($pdo, $id)
{
    return $pdo->prepare("DELETE FROM produtos WHERE id = ?")->execute([$id]);
}
?>