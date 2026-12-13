
<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

if (!validarTokenCSRF($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requisição inválida. Atualize a página e tente novamente.');
}

$emailRecebido = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (!is_string($emailRecebido) || !is_string($senha)) {
    $_SESSION['erro_login'] = 'E-mail ou senha inválidos.';
    header('Location: login.php');
    exit;
}

$email = trim($emailRecebido);

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
    $_SESSION['erro_login'] = 'E-mail ou senha inválidos.';
    header('Location: login.php');
    exit;
}

$bloqueadoPor = segundosBloqueioLogin($email);
if ($bloqueadoPor > 0) {
    $_SESSION['erro_login'] = 'Muitas tentativas incorretas. Aguarde 15 minutos antes de tentar novamente.';
    $_SESSION['email_login_bloqueado'] = $email;
    header('Location: login.php');
    exit;
}

if ($pdo === null) {
    $_SESSION['erro_login'] = 'O login está indisponível agora. Tente novamente mais tarde.';
    header('Location: login.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, senha, tipo
         FROM usuarios
         WHERE email = :email
         LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    error_log('Falha ao consultar usuário para login: ' . $e->getMessage());
    $_SESSION['erro_login'] = 'O login está indisponível agora. Tente novamente mais tarde.';
    header('Location: login.php');
    exit;
}

if ($usuario && password_verify($senha, $usuario['senha'])) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['nome'] = $usuario['nome'];
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['tipo'] = $usuario['tipo'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    limparTentativasLogin($email);

    header('Location: index.php');
    exit;
}

$_SESSION['email_login_bloqueado'] = $email;
$tentativasRestantes = registrarFalhaLogin($email);

if ($tentativasRestantes === 0) {
    $_SESSION['erro_login'] = 'Muitas tentativas incorretas. Aguarde 15 minutos antes de tentar novamente.';
} else {
    $_SESSION['erro_login'] = 'E-mail ou senha incorretos. Restam ' . $tentativasRestantes . ' tentativa(s).';
}

header('Location: login.php');
exit;
