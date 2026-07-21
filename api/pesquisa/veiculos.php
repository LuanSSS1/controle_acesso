<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/PDOconectar.php';
try {
    $stmt = Conectar()->prepare('SELECT veiculo_id, placa, datahoraentrada FROM veiculo WHERE passagem = 0 AND datahorasaida IS NULL AND empresa_id = :empresa ORDER BY veiculo_id DESC');
    $stmt->execute([':empresa' => $_SESSION['empresaid']]);
    apiResponse($stmt->fetchAll());
} catch (Throwable $e) { error_log($e->getMessage()); apiError('Não foi possível consultar os veículos.', 500); }
