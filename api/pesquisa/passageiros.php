<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/PDOconectar.php';
$data = requestJson();
$veiculoId = filter_var($data['veiculoid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$veiculoId) apiError('Veículo inválido.');
try {
    $stmt = Conectar()->prepare('SELECT pessoa_id, nome FROM pessoa WHERE veiculosaida_id = :veiculo AND empresa_id = :empresa AND datahorasaida IS NULL');
    $stmt->execute([':veiculo' => $veiculoId, ':empresa' => $_SESSION['empresaid']]);
    apiResponse($stmt->fetchAll());
} catch (Throwable $e) { error_log($e->getMessage()); apiError('Não foi possível consultar os passageiros.', 500); }
