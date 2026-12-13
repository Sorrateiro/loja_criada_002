<?php
require_once __DIR__ . '/../includes/auth.php';
exigirAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel administrativo - Comida Italiana</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header class="site-header">
    <div class="logo">
        <img src="../assets/images/logo.svg" alt="Comida Italiana">
        <h1>Comida Italiana</h1>
    </div>
    <nav>
        <a href="../index.php">Voltar à loja</a>
        <form action="../logout.php" method="POST" class="logout-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(gerarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-secondary">Sair</button>
        </form>
    </nav>
</header>

<main class="container">
    <section class="form-section">
        <h2>Painel administrativo</h2>
        <p>Bem-vindo, <?= htmlspecialchars($_SESSION['nome'], ENT_QUOTES, 'UTF-8') ?>.</p>
        <p>Você está conectado como administrador.</p>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
