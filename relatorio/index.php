<?php 
$localizacao = "../";
include $localizacao . 'assets/sessao.php';

include $localizacao . "api/PDOconectar.php";

$pdo = Conectar();  
$sqlempresa = "SELECT * FROM empresa";  
  $stm = $pdo->prepare($sqlempresa);
  $stm->execute();
  $resultempresa = $stm->fetchAll(PDO::FETCH_ASSOC);

$sqlusuario = "SELECT usuario_id, nome FROM usuario";
$stm = $pdo->prepare($sqlusuario);
  $stm->execute();
  $resultusuario = $stm->fetchAll(PDO::FETCH_ASSOC);

$pdo = null;
include $localizacao . "assets/topo.php";
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Relatórios</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Principal</a>
        </li>        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Opções
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Principal</a></li>            
          </ul>
        </li>        
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Localizar" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Ir</button>
      </form>
    </div>
  </div>
</nav>

<div class="container mt-4">
<form action="report.php" method="POST" target="_blank">
<div class="row g-3">
    <div class="col-auto">
        <div class="mb-3">
        <label for="selectEmpresa" class="form-label">Empresa:</label>
            <select class="form-select" name="empresaid" id="selectEmpresa">
            <option selected value="<?=htmlspecialchars((string)$_SESSION['empresaid'], ENT_QUOTES, 'UTF-8');?>">Minha empresa</option>
            <?php foreach ($resultempresa as $item){ ?>
            <option value="<?=$item['empresa_id'];?>"><?=$item['nome'];?></option>
           <?php } ?>
            </select>
        </div>
    </div>
    <div class="col-auto">
        <div class="mb-3">
        <label for="selectUsuario" class="form-label">Usuário:</label>
            <select class="form-select" name="usuarioid" id="selectUsuario">
            <option selected value="0">Todos</option>
            <?php foreach ($resultusuario as $item){ ?>
            <option value="<?=$item['usuario_id'];?>"><?=$item['nome'];?></option>
            <?php } ?>
            </select>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-auto">
        <div class="mb-3">
        <label for="dataInicial" class="form-label">Data Inicial:</label>
            <input type="date" class="form-control" name="datainicial" id="dataInicial">
        </div>
    </div>
    <div class="col-auto">
        <div class="mb-3">
        <label for="dataFinal" class="form-label">Data Final:</label>
            <input type="date" class="form-control" name="datafinal" id="dataFinal">
        </div>
    </div> 
</div>

<div class="row g-3">
    <div class="col-auto">
       <div class="mb-3">
        <label for="txtPlaca" class="form-label">Placa:</label>
        <input type="text" name="placa" id="txtPlaca" class="form-control">
       </div>
    </div>
    <div class="col-auto">
        <div class="mb-3">
        <label for="selectTipo" class="form-label">Tipo:</label>
            <select class="form-select" name="tipo" id="selectTipo">
            <option selected value="0">Todas</option>
            <option value="1">Entrada</option>
            <option value="2">Saída</option>
            <option value="3">Só Travessia</option>
            </select>
        </div>
    </div> 
</div>

<div class="row g-3">
    <div class="col-auto">
        <button type="submit" class="btn btn-success">Gerar</button>
    </div> 
</div>
</form>
</div>

<footer class="footer mt-auto py-3 bg-light">
  <div class="container">
    <span class="text-muted">Imperial Segurança Eletrônica ® 2021</span>
  </div>
</footer>

<?php include $localizacao . "assets/rodape.php"; ?>
