<?php 
$localizacao = "";
require_once __DIR__ . '/config.php';
include $localizacao . "api/PDOconectar.php";
$title = appConfig('APP_NAME', 'Controle de Acesso') . ' - Login';

$mensagem = "";

if(isset($_GET['erro'])){
    $erro = (int)$_GET['erro'];
    switch ($erro){
        case 1:
          $mensagem = "Sem dados para login.";
        break;
        case 2:
          $mensagem = "Dados de login ou senha incorretos.";
        break;
        case 3:
            $mensagem = "Usuario não logado.";
          break;
    }
 }

 if (isset($_GET['logout'])){
    session_name(appConfig('APP_SESSION_NAME', 'controle_acesso_session'));
    session_start(); 
    $_SESSION = array();
    session_destroy(); 
    header('Location: login.php');
    exit;
}


if (isset($_GET['tentarlogin'])){
    $loginSeguro = trim((string)($_POST['login'] ?? ''));
    $senhaSegura = (string)($_POST['senha'] ?? '');
    if ($loginSeguro === '' || $senhaSegura === '') {
        header('Location: login.php?erro=1');
        exit;
    }
    try {
        $pdoSeguro = Conectar();
        $stmSeguro = $pdoSeguro->prepare('SELECT usuario_id, nome, endereco, login, senha, empresa_id FROM usuario WHERE login = :login LIMIT 1');
        $stmSeguro->execute([':login' => $loginSeguro]);
        $usuarioSeguro = $stmSeguro->fetch();
        if (!$usuarioSeguro || !password_verify($senhaSegura, $usuarioSeguro['senha'])) {
            header('Location: login.php?erro=2');
            exit;
        }
        if (password_needs_rehash($usuarioSeguro['senha'], PASSWORD_DEFAULT)) {
            $pdoSeguro->prepare('UPDATE usuario SET senha = :senha WHERE usuario_id = :id')->execute([
                ':senha' => password_hash($senhaSegura, PASSWORD_DEFAULT), ':id' => $usuarioSeguro['usuario_id']
            ]);
        }
        session_name(appConfig('APP_SESSION_NAME', 'controle_acesso_session'));
        session_start();
        session_regenerate_id(true);
        $_SESSION['usuarioid'] = (int)$usuarioSeguro['usuario_id'];
        $_SESSION['nome'] = $usuarioSeguro['nome'];
        $_SESSION['endereco'] = $usuarioSeguro['endereco'];
        $_SESSION['login'] = $usuarioSeguro['login'];
        $_SESSION['empresaid'] = (int)$usuarioSeguro['empresa_id'];
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        header('Location: login.php?erro=2');
        exit;
    }
    
    $login = ( isset($_POST['login']) ) ? $_POST['login'] : null;
    $senha = ( isset($_POST['senha']) ) ? $_POST['senha'] : null;    

    if ($login == null || $senha == null){ //verifica se foi digitado algum dado no login e senha
        header("location:login.php?erro=1");
    }    
    $pdo = Conectar();  
    $sql = 'SELECT * FROM usuario WHERE login = :login LIMIT 1';
    $stm = $pdo->prepare($sql);
    $stm->execute([':login' => $login]);
    $result = $stm->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($result) == 0){ // verifica se login e senha estão corretos
        header("location:login.php?erro=2");    
    }
    else{        
        session_start(); 
        foreach ($result as $item) { 
            $_SESSION["usuarioid"] = $item["usuario_id"];
            $_SESSION["nome"] = $item["nome"];
            $_SESSION["endereco"] = $item["endereco"];
            $_SESSION["login"] = $item["login"];
            $_SESSION["empresaid"] = $item["empresa_id"];     
            header("Location: index.php");            
        exit;   
        }
    }   
$pdo = null;
}
include $localizacao . "assets/topo.php";
?>
<style>
    html,
body {
  height: 100%;
}

body {
  display: flex;
  align-items: center;
  padding-top: 40px;
  padding-bottom: 40px;
  background-color: #f5f5f5;
}

.form-signin {
  width: 100%;
  max-width: 330px;
  padding: 15px;
  margin: auto;
}

.form-signin .checkbox {
  font-weight: 400;
}

.form-signin .form-floating:focus-within {
  z-index: 2;
}

.form-signin input[type="email"] {
  margin-bottom: -1px;
  border-bottom-right-radius: 0;
  border-bottom-left-radius: 0;
}

.form-signin input[type="password"] {
  margin-bottom: 10px;
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
<main class="form-signin text-center">
    <?php if($mensagem){ ?>
        <div class="alert alert-danger" role="alert">
        <?=$mensagem;?>
        </div>
    <?php } ?>
  <form action="login.php?tentarlogin=1" method="POST">
    <img class="mb-4" src="assets/img/logoacess.png" alt="" width="68" height="70">
    <h1 class="h3 mb-3 fw-normal">Login</h1>

    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" name="login" placeholder="usuario">
      <label for="floatingInput">Usuário</label>
    </div>
    <div class="form-floating">
      <input type="password" class="form-control" id="floatingPassword" name="senha" placeholder="senha">
      <label for="floatingPassword">Senha</label>
    </div>
    <!--
    <div class="checkbox mb-3">
      <label>
        <input type="checkbox" value="remember-me"> Lembrar
      </label>
    </div> -->
    <button class="w-100 btn btn-lg btn-primary" type="submit">Logar</button>
    <p class="mt-5 mb-3 text-muted">Imperial Segurança © 2021</p>
  </form>
</main>
<?php include $localizacao . "assets/rodape.php"; ?>
