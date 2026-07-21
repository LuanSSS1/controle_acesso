<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/PDOconectar.php';

$data = requestJson();
$placa = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)($data['placa'] ?? '')));
$passagem = (int)($data['passagem'] ?? 0) === 1 ? 1 : 0;
if (!preg_match('/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/', $placa)) apiError('Placa inválida.');

try {
    $pdo = Conectar();
    $stmt = $pdo->prepare('INSERT INTO veiculo (placa, passagem, empresa_id, usuario_id) VALUES (:placa, :passagem, :empresa, :usuario)');
    $stmt->execute([':placa' => $placa, ':passagem' => $passagem, ':empresa' => $_SESSION['empresaid'], ':usuario' => $_SESSION['usuarioid']]);
    apiResponse(['idveiculo' => (int)$pdo->lastInsertId()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    apiError('Não foi possível registrar o veículo.', 500);
}
