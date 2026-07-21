<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/PDOconectar.php';

$data = requestJson();
$veiculoId = filter_var($data['veiculoid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$passageiros = $data['passageiros'] ?? [];
$passagem = (int)($data['passagem'] ?? 0) === 1 ? 1 : 0;
if (!$veiculoId || !is_array($passageiros)) apiError('Dados de passageiros inválidos.');

try {
    $pdo = Conectar();
    $veiculo = $pdo->prepare('SELECT veiculo_id FROM veiculo WHERE veiculo_id = :id AND empresa_id = :empresa');
    $veiculo->execute([':id' => $veiculoId, ':empresa' => $_SESSION['empresaid']]);
    if (!$veiculo->fetch()) apiError('Veículo não encontrado.', 404);
    $stmt = $pdo->prepare('INSERT INTO pessoa (passagem, nome, cpf, rg, empresa_id, usuario_id, veiculoentrada_id, veiculosaida_id) VALUES (:passagem, :nome, :cpf, :rg, :empresa, :usuario, :veiculo, :veiculo)');
    foreach ($passageiros as $item) {
        $nome = trim((string)($item['nome'] ?? ''));
        $cpf = trim((string)($item['cpf'] ?? ''));
        $rg = trim((string)($item['rg'] ?? ''));
        if (mb_strlen($nome) < 3 || ($cpf === '' && $rg === '')) apiError('Dados de passageiro inválidos.');
        $stmt->execute([':passagem' => $passagem, ':nome' => $nome, ':cpf' => $cpf, ':rg' => $rg, ':empresa' => $_SESSION['empresaid'], ':usuario' => $_SESSION['usuarioid'], ':veiculo' => $veiculoId]);
    }
    apiResponse(['sucesso' => true]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    apiError('Não foi possível registrar os passageiros.', 500);
}
