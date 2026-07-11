<?php
// Configurações de conexão - ATENÇÃO: Não use credenciais reais em códigos públicos!
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Seu usuário do banco
define('DB_PASS', '');     // Sua senha do banco
define('DB_NAME', 'comida_italiana_db');

$pdo = null;
$db_error = null;

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", 
                    DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $db_error = $e->getMessage();
}

// Iniciar a sessão para manter o estado do usuário
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
