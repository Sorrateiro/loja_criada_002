
<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

if (!validarTokenCSRF($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requisição inválida. Atualize a página e tente novamente.');
}

$nomeRecebido = $_POST['nome'] ?? '';
$emailRecebido = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmar_senha'] ?? '';

if (!is_string($nomeRecebido) || !is_string($emailRecebido) ||
    !is_string($senha) || !is_string($confirmarSenha)) {
    $_SESSION['erro_cadastro'] = 'Os dados enviados são inválidos.';
    header('Location: cadastro.php');
    exit;
}

$nome = trim($nomeRecebido);
$email = trim($emailRecebido);

if ($nome === '' || strlen($nome) > 100) {
    $_SESSION['erro_cadastro'] = 'Informe um nome válido.';
    header('Location: cadastro.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $_SESSION['erro_cadastro'] = 'Informe um e-mail válido.';
    header('Location: cadastro.php');
    exit;
}

if (strlen($senha) < 8) {
    $_SESSION['erro_cadastro'] = 'A senha deve ter pelo menos 8 caracteres.';
    header('Location: cadastro.php');
    exit;
}

if ($senha !== $confirmarSenha) {
    $_SESSION['erro_cadastro'] = 'As senhas não são iguais.';
    header('Location: cadastro.php');
    exit;
}

if ($pdo === null) {
    $_SESSION['erro_cadastro'] = 'Não foi possível concluir o cadastro agora. Tente novamente mais tarde.';
    header('Location: cadastro.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);

    if ($stmt->fetch()) {
        $_SESSION['erro_cadastro'] = 'Este e-mail já está cadastrado.';
        header('Location: cadastro.php');
        exit;
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        "INSERT INTO usuarios (nome, email, senha, tipo)
         VALUES (:nome, :email, :senha, 'cliente')"
    );
    $stmt->execute([
        'nome' => $nome,
        'email' => $email,
        'senha' => $senhaHash,
    ]);
} catch (PDOException $e) {
    error_log('Falha ao cadastrar usuário: ' . $e->getMessage());
    $_SESSION['erro_cadastro'] = 'Não foi possível concluir o cadastro agora. Tente novamente mais tarde.';
    header('Location: cadastro.php');
    exit;
}

$_SESSION['sucesso_cadastro'] = 'Cadastro realizado! Faça seu login.';
header('Location: login.php');
exit;
