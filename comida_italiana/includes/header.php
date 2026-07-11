<?php 
// Função simples para buscar o contador de itens no carrinho (Exemplo)
function get_carrinho_count($pdo, $usuario_id) {
    // Consulta ao banco: Conta quantos produtos foram adicionados por este usuário
    $stmt = $pdo->query("SELECT COUNT(*) FROM carrinho WHERE usuario_id = " . $usuario_id);
    return $stmt->fetchColumn(); 
}

// Função para buscar o contador de favoritos
function get_favoritos_count($pdo, $usuario_id) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM favoritos WHERE usuario_id = " . $usuario_id);
    return $stmt->fetchColumn(); 
}

// Determina os contadores (Verifica se o usuário está logado antes de rodar a função)
$carrinho_count = $_SESSION['user_id'] ? get_carrinho_count($pdo, $_SESSION['user_id']) : 0;
$favoritos_count = $_SESSION['user_id'] ? get_favoritos_count($pdo, $_SESSION['user_id']) : 0;

// Se não estiver logado, o usuário ainda pode navegar.
?>
<header class="site-header">
    <div class="logo">
        <img src="./assets/images/logo.png" alt="Comida Italiana Logo">
        <h1>Comida Italiana</h1>
    </div>
    <nav>
        <!-- Links de Categoria -->
        <a href="#pratos-dia">Pratos do Dia</a>
        <a href="#pratos-famosos">Pratos Famosos</a>
        <a href="#pratos-casa">Pratos de Casa</a>

        <!-- Botões Funcionais (Sempre visíveis) -->
        <a href="carrinho.php" class="nav-btn cart-btn">🛒 Carrinho (<?php echo $carrinho_count; ?>)</a>
        <a href="favoritos.php" class="nav-btn fav-btn">❤️ Favoritos (<?php echo $favoritos_count; ?>)</a>

        <!-- Login/Logout -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?>!</span>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container"> 
<!-- O restante do conteúdo virá aqui -->
