<?php
// Substitua o array $produtos antigo por:
include 'db.php';
$produtos = getProdutos($pdo);

// Mantenha o restante do código igual (config, form de contato, HTML...)

// config.php - Configurações básicas
$confeitaria = [
    'nome' => 'Doce Sonho Confeitaria',
    'telefone' => '(11) 99999-9999',
    'email' => 'contato@docesonho.com.br',
    'endereco' => 'Rua Doce, 123 - Centro, São Paulo - SP',
    'horario' => 'Seg-Sex: 8h-20h | Sáb: 8h-18h | Dom: 9h-15h'
];

// Produtos em destaque
$produtos = [
    [
        'nome' => 'Bolo de Chocolate',
        'preco' => 'R$ 89,90',
        'descricao' => 'Bolo de chocolate com recheio de brigadeiro e cobertura de ganache.',
        'imagem' => 'bolo-chocolate.jpg'
    ],
    [
        'nome' => 'Macarons Artesanais',
        'preco' => 'R$ 4,50/un',
        'descricao' => 'Macarons em diversas sabores: morango, pistache, chocolate e limão.',
        'imagem' => 'macarons.jpg'
    ],
    [
        'nome' => 'Torta de Limão',
        'preco' => 'R$ 65,00',
        'descricao' => 'Torta de limão siciliano com merengue italiano.',
        'imagem' => 'torta-limao.jpg'
    ]
];

// Processa formulário de contato
$mensagem_enviada = false;
$erros = [];

if ($_POST) {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (empty($nome) || empty($email) || empty($telefone) || empty($mensagem)) {
        $erros[] = "Todos os campos são obrigatórios!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Email inválido!";
    } else {
        // Aqui você pode integrar com um sistema de email ou banco de dados
        $mensagem_enviada = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $confeitaria['nome']; ?> - Doces Artesanais
    </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <div class="logo">
                <?php echo $confeitaria['nome']; ?>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#produtos">Produtos</a></li>
                <li><a href="#contato">Contato</a></li>
            </ul>
            <a href="#contato" class="cta-button">Peça Agora</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <h1>Doces que Encantam o Paladar</h1>
            <p>Confeitaria artesanal com ingredientes premium e sabores inesquecíveis</p>
            <a href="#contato" class="cta-button">Faça seu Pedido</a>
        </div>
    </section>

    <!-- Produtos -->
    <section id="produtos" class="produtos">
        <div class="container">
            <h2 class="section-title">Nossos Doces em Destaque</h2>
            <div class="produtos-grid">
                <?php foreach ($produtos as $index => $produto): ?>
                    <div class="produto-card fade-in" style="animation-delay: <?php echo $index * 0.2; ?>s">
                        <div class="produto-imagem">
                            <i class="fas fa-birthday-cake"></i>
                        </div>
                        <h3 class="produto-nome">
                            <?php echo $produto['nome']; ?>
                        </h3>
                        <div class="produto-preco">
                            <?php echo $produto['preco']; ?>
                        </div>
                        <p>
                            <?php echo $produto['descricao']; ?>
                        </p>
                        <a href="#contato" class="cta-button">Peça Agora</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contato -->
    <section id="contato" class="contato">
        <div class="container">
            <div class="contato-grid">
                <div class="info-contato">
                    <h3><i class="fas fa-heart"></i> Fale Conosco</h3>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <span>
                            <?php echo $confeitaria['telefone']; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <span>
                            <?php echo $confeitaria['email']; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>
                            <?php echo $confeitaria['endereco']; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <span>
                            <?php echo $confeitaria['horario']; ?>
                        </span>
                    </div>
                </div>

                <form method="POST">
                    <?php if ($mensagem_enviada): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Mensagem enviada com sucesso! Entraremos em contato em
                            breve.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($erros)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo implode('<br>', $erros); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Nome Completo</label>
                        <input type="text" name="nome" value="<?php echo $_POST['nome'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Telefone/WhatsApp</label>
                        <input type="tel" name="telefone" value="<?php echo $_POST['telefone'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Mensagem</label>
                        <textarea name="mensagem" placeholder="Conte-nos sobre seu pedido ou dúvidas..."
                            required><?php echo $_POST['mensagem'] ?? ''; ?></textarea>
                    </div>

                    <button type="submit" class="cta-button" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024
                <?php echo $confeitaria['nome']; ?>. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>