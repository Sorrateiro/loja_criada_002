<?php
function get_carrinho_count($pdo, $usuario_id) {
    if (!$pdo || empty($usuario_id)) {
        return 0;
    }

    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM carrinho WHERE usuario_id = " . (int)$usuario_id);
        return (int) $stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

function get_favoritos_count($pdo, $usuario_id) {
    if (!$pdo || empty($usuario_id)) {
        return 0;
    }

    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM favoritos WHERE usuario_id = " . (int)$usuario_id);
        return (int) $stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$nome_usuario = isset($_SESSION['nome']) ? $_SESSION['nome'] : '';
$carrinho_count = $user_id ? get_carrinho_count($pdo, $user_id) : 0;
$favoritos_count = $user_id ? get_favoritos_count($pdo, $user_id) : 0;
?>
<header class="site-header">
    <div class="logo">
        <img src="assets/images/logo.svg" alt="Comida Italiana Logo">
        <h1>Comida Italiana</h1>
    </div>
    <nav>
        <a href="#pratos-dia">Pratos do Dia</a>
        <a href="#pratos-famosos">Pratos Famosos</a>
        <a href="#pratos-casa">Pratos de Casa</a>

        <a href="carrinho.php" class="nav-btn cart-btn">🛒 Carrinho (<?php echo $carrinho_count; ?>)</a>
        <a href="favoritos.php" class="nav-btn fav-btn">❤️ Favoritos (<?php echo $favoritos_count; ?>)</a>

        <?php if (!empty($user_id)): ?>
            <span>Bem-vindo, <?php echo htmlspecialchars($nome_usuario); ?>!</span>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
