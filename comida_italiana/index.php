<?php
require_once __DIR__ . '/includes/auth.php';

$produtos = [
    'lasanha' => [
        'nome' => 'Lasanha à bolonhesa',
        'descricao' => 'Camadas de massa fresca, molho bolonhesa e queijo gratinado.',
        'preco' => 42.90,
        'categoria' => 'pratos-famosos',
    ],
    'carbonara' => [
        'nome' => 'Fettuccine à carbonara',
        'descricao' => 'Massa artesanal com molho cremoso, parmesão e toque de pimenta.',
        'preco' => 38.50,
        'categoria' => 'pratos-famosos',
    ],
    'pizza' => [
        'nome' => 'Pizza margherita',
        'descricao' => 'Molho de tomate, muçarela, manjericão fresco e azeite.',
        'preco' => 46.00,
        'categoria' => 'pratos-famosos',
    ],
    'nhoque' => [
        'nome' => 'Nhoque de batata',
        'descricao' => 'Nhoque artesanal servido com molho de tomate da casa.',
        'preco' => 35.90,
        'categoria' => 'pratos-casa',
    ],
    'risoto' => [
        'nome' => 'Risoto de cogumelos',
        'descricao' => 'Arroz arbóreo cremoso com cogumelos e parmesão.',
        'preco' => 44.90,
        'categoria' => 'pratos-casa',
    ],
    'ravioli' => [
        'nome' => 'Ravioli de ricota',
        'descricao' => 'Massa recheada com ricota, servida com manteiga e sálvia.',
        'preco' => 39.90,
        'categoria' => 'pratos-casa',
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCSRF($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Requisição inválida. Atualize a página e tente novamente.');
    }

    $produtoId = $_POST['produto_id'] ?? '';
    $acao = $_POST['acao'] ?? '';

    if (!is_string($produtoId) || !isset($produtos[$produtoId]) ||
        !is_string($acao) || !in_array($acao, ['adicionar', 'favoritar'], true)) {
        http_response_code(400);
        exit('Ação ou produto inválido.');
    }

    if ($acao === 'adicionar') {
        $_SESSION['carrinho'] = $_SESSION['carrinho'] ?? [];
        $_SESSION['carrinho'][$produtoId] = (int) ($_SESSION['carrinho'][$produtoId] ?? 0) + 1;
        $_SESSION['mensagem_produto'] = $produtos[$produtoId]['nome'] . ' adicionado ao carrinho.';
    } else {
        $_SESSION['favoritos'] = $_SESSION['favoritos'] ?? [];
        if (in_array($produtoId, $_SESSION['favoritos'], true)) {
            $_SESSION['favoritos'] = array_values(array_diff($_SESSION['favoritos'], [$produtoId]));
            $_SESSION['mensagem_produto'] = $produtos[$produtoId]['nome'] . ' removido dos favoritos.';
        } else {
            $_SESSION['favoritos'][] = $produtoId;
            $_SESSION['mensagem_produto'] = $produtos[$produtoId]['nome'] . ' adicionado aos favoritos.';
        }
    }

    header('Location: index.php#' . $produtos[$produtoId]['categoria']);
    exit;
}

$mensagemProduto = $_SESSION['mensagem_produto'] ?? '';
unset($_SESSION['mensagem_produto']);
$carrinho = $_SESSION['carrinho'] ?? [];
$favoritos = $_SESSION['favoritos'] ?? [];
$quantidadeCarrinho = array_sum(array_map('intval', $carrinho));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comida Italiana</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>

<section id="pratos-dia" class="category-section">
    <h2>Pratos do Dia</h2>
    <div class="product-summary">
        <span>Carrinho: <?= $quantidadeCarrinho ?> produto(s)</span>
        <span>Favoritos: <?= count($favoritos) ?></span>
    </div>
    <?php if ($mensagemProduto !== ''): ?>
        <p class="form-message success" role="status">
            <?= htmlspecialchars($mensagemProduto, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>
    <div class="product-grid">
        <article class="product-card">
            <img src="assets/images/prato_dia.svg" alt="Prato italiano do dia">
            <h3>Especial da casa</h3>
            <p class="description">Uma sugestão italiana preparada para você.</p>
            <span class="price">Consulte disponibilidade</span>
        </article>
    </div>
</section>

<article id="artigo-famosos" class="article-content">
    <h2>O guia dos pratos mais famosos da Itália</h2>
    <p>A culinária italiana é mundialmente reconhecida por sua riqueza e variedade. Desde a simplicidade de um bom pão artesanal até massas preparadas com ingredientes frescos, cada região possui suas especialidades.</p>
</article>

<section id="pratos-famosos" class="category-section">
    <h2>Pratos Famosos</h2>
    <div class="product-grid">
        <?php foreach ($produtos as $produtoId => $produto): ?>
            <?php if ($produto['categoria'] !== 'pratos-famosos') continue; ?>
            <article class="product-card">
                <img src="assets/images/prato_dia.svg" alt="<?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>">
                <h3><?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="description"><?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
                <span class="price">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></span>
                <div class="product-actions">
                    <form method="POST" action="index.php#<?= htmlspecialchars($produto['categoria'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(gerarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="produto_id" value="<?= htmlspecialchars($produtoId, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" name="acao" value="adicionar">Adicionar ao carrinho</button>
                        <button type="submit" name="acao" value="favoritar" class="favorite-button" aria-pressed="<?= in_array($produtoId, $favoritos, true) ? 'true' : 'false' ?>">
                            <?= in_array($produtoId, $favoritos, true) ? '♥ Favoritado' : '♡ Favoritar' ?>
                        </button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section id="pratos-casa" class="category-section">
    <h2>Pratos de Casa</h2>
    <div class="product-grid">
        <?php foreach ($produtos as $produtoId => $produto): ?>
            <?php if ($produto['categoria'] !== 'pratos-casa') continue; ?>
            <article class="product-card">
                <img src="assets/images/prato_dia.svg" alt="<?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>">
                <h3><?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="description"><?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
                <span class="price">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></span>
                <div class="product-actions">
                    <form method="POST" action="index.php#<?= htmlspecialchars($produto['categoria'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(gerarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="produto_id" value="<?= htmlspecialchars($produtoId, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" name="acao" value="adicionar">Adicionar ao carrinho</button>
                        <button type="submit" name="acao" value="favoritar" class="favorite-button" aria-pressed="<?= in_array($produtoId, $favoritos, true) ? 'true' : 'false' ?>">
                            <?= in_array($produtoId, $favoritos, true) ? '♥ Favoritado' : '♡ Favoritar' ?>
                        </button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
