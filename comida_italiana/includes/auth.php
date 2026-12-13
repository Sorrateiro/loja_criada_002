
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
