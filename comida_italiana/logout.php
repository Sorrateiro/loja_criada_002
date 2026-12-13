<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!validarTokenCSRF($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requisição inválida. Atualize a página e tente novamente.');
}

// Remove os dados da sessão e invalida o cookie antes de voltar à loja.
$_SESSION = [];
$params = session_get_cookie_params();

if (ini_get('session.use_cookies')) {
    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}

session_destroy();
header('Location: index.php');
exit;
