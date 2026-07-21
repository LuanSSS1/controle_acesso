<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
date_default_timezone_set(appConfig('APP_TIMEZONE', 'America/Porto_Velho'));
session_name(appConfig('APP_SESSION_NAME', 'controle_acesso_session'));
session_start();

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['usuarioid'], $_SESSION['empresaid'])) {
    apiResponse(['status_message' => 'Não autenticado.'], 401);
}

function requestJson(): array
{
    $body = file_get_contents('php://input');
    $data = json_decode($body ?: '', true);
    if (!is_array($data)) {
        apiResponse(['status_message' => 'Dados inválidos.'], 400);
    }
    return $data;
}

function apiResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function apiError(string $message, int $status = 400): never
{
    apiResponse(['status_message' => $message], $status);
}
