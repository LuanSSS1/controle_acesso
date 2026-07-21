<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/PDOconectar.php';

$data = requestJson();
$veiculoId = filter_var($data['veiculoid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$veiculoId) apiError('Veículo inválido.');

try {
    $pdo = Conectar();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('UPDATE veiculo SET datahorasaida = NOW() WHERE veiculo_id = :id AND empresa_id = :empresa AND passagem = 0 AND datahorasaida IS NULL');
    $stmt->execute([':id' => $veiculoId, ':empresa' => $_SESSION['empresaid']]);
    if ($stmt->rowCount() !== 1) {
        $pdo->rollBack();
        apiError('Veículo não encontrado ou já finalizado.', 404);
    }
    $pdo->prepare('UPDATE pessoa SET datahorasaida = NOW() WHERE veiculosaida_id = :id AND empresa_id = :empresa AND datahorasaida IS NULL')
        ->execute([':id' => $veiculoId, ':empresa' => $_SESSION['empresaid']]);
    $pdo->commit();
    apiResponse(['sucesso' => true]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    apiError('Não foi possível registrar a saída.', 500);
}
