<?php
$userId = $_SESSION['user_id'] ?? null;
$nomeUsuario = $_SESSION['nome'] ?? '';
$tipoUsuario = $_SESSION['tipo'] ?? '';
?>
<header class="site-header">
    <div class="logo">
        <img src="assets/images/logo.svg" alt="Comida Italiana Logo">
        <h1>Comida Italiana</h1>
    </div>
    <nav>
        <a href="index.php#pratos-dia">Pratos do Dia</a>
        <a href="index.php#pratos-famosos">Pratos Famosos</a>
        <a href="index.php#pratos-casa">Pratos de Casa</a>

        <?php if ($userId): ?>
            <span>Olá, <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8') ?>!</span>
            <?php if ($tipoUsuario === 'admin'): ?>
                <a href="admin/admin.php">Painel administrativo</a>
            <?php endif; ?>
            <form action="logout.php" method="POST" class="logout-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(gerarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-secondary">Sair</button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">Entrar</a>
            <a href="cadastro.php">Criar conta</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
