<?php
require_once dirname(__DIR__) . '/config.php';
date_default_timezone_set(appConfig('APP_TIMEZONE', 'America/Porto_Velho'));
if (!isset($localizacao)){
    $localizacao = "";
}
session_name(appConfig('APP_SESSION_NAME', 'controle_acesso_session'));
session_start();
// Verifica se existe os dados da sessão de login 
if(!isset($_SESSION["usuarioid"]) || !isset($_SESSION["login"])) 
{ 
// Usuário não logado! Redireciona para a página de login 
header("Location: ".$localizacao."login.php?erro=3"); 
exit; 
}
?>
