<?php include 'includes/conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comida Italiana</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<section id="pratos-dia" class="category-section">
    <h2>🔥 Pratos do Dia</h2>
    <div class="product-grid">
        <!-- Aqui você fará um LOOP PHP para exibir 10 produtos (ex: $produtos = $pdo->query("SELECT * FROM produtos WHERE categoria_id = 1 LIMIT 10");) -->
        <?php for ($i = 1; $i <= 3; $i++): ?>
            <!-- Exemplo de Cartão Produto - PHP/HTML -->
            <div class="product-card" data-id="1">
                <img src="assets/images/prato_dia.svg" alt="Nome do Prato">
                <h3>Prato Fictício 1</h3>
                <p class="description">Descrição curta...</p>
                <span class="price">R$ 79,90</span>
                <button class="btn add-to-cart" data-product-id="1">🛒 Adicionar</button>
                <button class="btn favorite-item" data-product-id="1">❤️ Favoritar</button>
            </div>
        <?php endfor; ?>
    </div>
</section>

<!-- Seção de Conteúdo Artigo -->
<article id="artigo-famosos" class="article-content container">
    <h2>🍝 O Guia dos Pratos Mais Famosos da Itália</h2>
    <p>A culinária italiana é mundialmente reconhecida por sua riqueza e variedade. Desde a simplicidade de um bom pão artesanal até o luxo de massas cremosas, cada região possui suas especialidades...</p>
    <!-- Conteúdo rico aqui -->
</article>

<section id="pratos-famosos" class="category-section">
    <h2>✨ Pratos Famosos</h2>
    <div class="product-grid">
        <!-- Repetir o loop PHP para a segunda categoria (10 produtos) -->
    </div>
</section>

<section id="pratos-casa" class="category-section">
    <h2>🏠 Pratos de Casa</h2>
    <div class="product-grid">
         <!-- Repetir o loop PHP para a terceira categoria (10 produtos) -->
    </div>
</section>


<?php include 'includes/footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
