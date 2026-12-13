
<?php

require_once __DIR__ . '/conexao.php';

// Agrupa verificações de autenticação, autorização administrativa e proteção CSRF.
function usuarioLogado()
{
    return isset($_SESSION['user_id']);
}

function exigirLogin()
{
    if (!usuarioLogado()) {
        header('Location: /comida_italiana/login.php');
        exit;
    }
}

function exigirAdmin()
{
    exigirLogin();

    if (($_SESSION['tipo'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Acesso negado.');
    }
}

function gerarTokenCSRF()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validarTokenCSRF($token)
{
    return isset($_SESSION['csrf_token']) &&
        is_string($token) &&
        hash_equals($_SESSION['csrf_token'], $token);
}

function segundosBloqueioLogin($email)
{
    if (!is_string($email) || $email === '') {
        return 0;
    }

    $chave = strtolower(trim($email));
    $tentativas = $_SESSION['tentativas_login'][$chave] ?? null;

    if (!is_array($tentativas) || empty($tentativas['bloqueado_ate'])) {
        return 0;
    }

    $restante = (int) $tentativas['bloqueado_ate'] - time();
    if ($restante <= 0) {
        unset($_SESSION['tentativas_login'][$chave]);
        return 0;
    }

    return $restante;
}

function registrarFalhaLogin($email)
{
    $chave = strtolower(trim($email));
    if (!isset($_SESSION['tentativas_login'])) {
        $_SESSION['tentativas_login'] = [];
    }

    $tentativa = $_SESSION['tentativas_login'][$chave] ?? ['quantidade' => 0, 'bloqueado_ate' => null];
    $tentativa['quantidade'] = (int) ($tentativa['quantidade'] ?? 0) + 1;

    if ($tentativa['quantidade'] >= 5) {
        $tentativa['bloqueado_ate'] = time() + (15 * 60);
    }

    $_SESSION['tentativas_login'][$chave] = $tentativa;

    if (!empty($tentativa['bloqueado_ate'])) {
        return 0;
    }

    return max(0, 5 - $tentativa['quantidade']);
}

function limparTentativasLogin($email)
{
    $chave = strtolower(trim($email));
    unset($_SESSION['tentativas_login'][$chave]);
    unset($_SESSION['email_login_bloqueado']);
}
