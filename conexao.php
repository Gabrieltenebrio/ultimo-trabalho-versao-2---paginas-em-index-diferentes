<?php
// verifica se esta rodando localmente no xampp ou no servidor do infinityfree
$hostAtual = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
$ehLocal = in_array($hostAtual, ['', 'localhost', '127.0.0.1'], true);

if ($ehLocal) {
    // configuracoes para conectar no banco local do xampp
    $servidor = getenv('DB_HOST') ?: '127.0.0.1';
    $banco = getenv('DB_NAME') ?: 'portfolio';
    $usuario = getenv('DB_USER') ?: 'root';
    $senha = getenv('DB_PASS') ?: '';
} else {
    // configuracoes para conectar no banco do infinityfree
    $servidor = getenv('DB_HOST') ?: 'sql209.infinityfree.com';
    $banco = getenv('DB_NAME') ?: 'if0_43527681_adm';
    $usuario = getenv('DB_USER') ?: 'if0_43527681';
    $senha = getenv('DB_PASS') ?: '8PTmil0sYWH';
}

// cria a conexao com o mysql usando pdo e ativa avisos de erro
$pdo = new PDO(
    "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
    $usuario,
    $senha,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
