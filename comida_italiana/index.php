<?php
require_once __DIR__ . '/includes/auth.php';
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
    <p>Em breve, novidades do nosso cardápio.</p>
</section>

<section id="pratos-casa" class="category-section">
    <h2>Pratos de Casa</h2>
    <p>Em breve, novidades do nosso cardápio.</p>
</section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
