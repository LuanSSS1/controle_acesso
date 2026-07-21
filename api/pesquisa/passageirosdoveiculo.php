<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/PDOconectar.php';
$data = requestJson();
$placa = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)($data['placa'] ?? '')));
if (!preg_match('/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/', $placa)) apiError('Placa inválida.');
try {
    $sql = 'SELECT p.nome, p.cpf, p.rg FROM pessoa p INNER JOIN veiculo v ON v.veiculo_id = p.veiculoentrada_id WHERE v.veiculo_id = (SELECT veiculo_id FROM veiculo WHERE placa = :placa AND empresa_id = :empresa ORDER BY veiculo_id DESC LIMIT 1) AND p.empresa_id = :empresa';
    $stmt = Conectar()->prepare($sql);
    $stmt->execute([':placa' => $placa, ':empresa' => $_SESSION['empresaid']]);
    apiResponse($stmt->fetchAll());
} catch (Throwable $e) { error_log($e->getMessage()); apiError('Não foi possível consultar os passageiros.', 500); }
