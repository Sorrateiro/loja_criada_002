<?php
require_once __DIR__ . '/includes/auth.php';

if (usuarioLogado()) {
    header('Location: index.php');
    exit;
}

$erro = $_SESSION['erro_login'] ?? '';
$sucesso = $_SESSION['sucesso_cadastro'] ?? '';
$emailBloqueado = $_SESSION['email_login_bloqueado'] ?? '';
$bloqueadoPor = segundosBloqueioLogin($emailBloqueado);
unset($_SESSION['erro_login'], $_SESSION['sucesso_cadastro']);
unset($_SESSION['email_login_bloqueado']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Comida Italiana</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="form-section">
    <h2>Entrar na sua conta</h2>

    <?php if ($erro !== ''): ?>
        <p class="form-message error" role="alert">
            <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($sucesso !== ''): ?>
        <p class="form-message success" role="status">
            <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="processa_login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(gerarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" maxlength="150" required>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit" <?= $bloqueadoPor > 0 ? 'disabled' : '' ?>>
            <?= $bloqueadoPor > 0
                ? 'Bloqueado por ' . ceil($bloqueadoPor / 60) . ' minuto(s)'
                : 'Entrar' ?>
        </button>
    </form>

    <p>Ainda não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
</section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
