<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

function Conectar()
{
    $servidor = appConfig('DB_HOST', '127.0.0.1');
    $banco = appConfig('DB_DATABASE');
    $usuario = appConfig('DB_USERNAME');
    $senha = appConfig('DB_PASSWORD');
    $porta = appConfig('DB_PORT', '3306');

    if (!$banco || !$usuario || $senha === null) {
        throw new RuntimeException('Configuração do banco de dados ausente. Verifique o arquivo .env.');
    }

    try {
        $dsn = "mysql:host={$servidor};dbname={$banco};port={$porta};charset=utf8mb4";
        $con = new PDO($dsn, $usuario, $senha, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $con;
    } catch (PDOException $e) {
        error_log('Erro de conexão com o banco: ' . $e->getMessage());
        throw new RuntimeException('Não foi possível conectar ao banco de dados.');
    }
}


?>
