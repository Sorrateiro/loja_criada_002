<?php
// Configurações de conexão - ATENÇÃO: Não use credenciais reais em códigos públicos!
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Seu usuário do banco
define('DB_PASS', '');     // Sua senha do banco
define('DB_NAME', 'comida_italiana_db');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", 
                    DB_USER, DB_PASS);
    // Configura o modo de erro para exceções (melhor prática)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}

// Iniciar a sessão para manter o estado do usuário
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
