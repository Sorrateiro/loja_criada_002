<?php
require_once __DIR__ . '/includes/auth.php';

$erro = $_SESSION['erro_cadastro'] ?? '';
unset($_SESSION['erro_cadastro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Comida Italiana</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="form-section">
    <h2>Criar uma conta</h2>

    <?php if ($erro !== ''): ?>
        <p class="form-message error" role="alert">
            <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="processa_cadastro.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(gerarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" maxlength="100" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" maxlength="150" required>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" minlength="8" required>

        <label for="confirmar_senha">Confirmar senha:</label>
        <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="8" required>

        <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem uma conta? <a href="login.php">Fazer login</a></p>
</section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
