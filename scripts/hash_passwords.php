<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Uso permitido apenas pela linha de comando.' . PHP_EOL);
}

require_once dirname(__DIR__) . '/api/PDOconectar.php';

$pdo = Conectar();
$usuarios = $pdo->query('SELECT usuario_id, senha FROM usuario')->fetchAll();
$atualizados = 0;

foreach ($usuarios as $usuario) {
    if (password_get_info($usuario['senha'])['algo'] !== null) {
        continue;
    }

    $stmt = $pdo->prepare('UPDATE usuario SET senha = :senha WHERE usuario_id = :id');
    $stmt->execute([
        ':senha' => password_hash($usuario['senha'], PASSWORD_DEFAULT),
        ':id' => $usuario['usuario_id'],
    ]);
    $atualizados++;
}

echo "Senhas protegidas: {$atualizados}" . PHP_EOL;
