<?php
/**
 * Conexão com MySQL usando variáveis de ambiente (.env)
 */

// Caminho do arquivo .env
$envPath = __DIR__ . '/.env';

// Carrega variáveis do arquivo .env (se existir)
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// Lê as variáveis do ambiente
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'test';

// Conexão
$conexao = mysqli_connect($host, $user, $pass, $dbname, $port);

// Verifica erros
if (!$conexao) {
    die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
}

// Charset
mysqli_set_charset($conexao, 'utf8mb4');
?>
