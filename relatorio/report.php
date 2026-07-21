<?php 
$localizacao = "../";
include $localizacao . 'assets/sessao.php';
include $localizacao . "api/PDOconectar.php";
$title = "Relatório";

$and = "";
$tipopesquisadata = "datahoraentrada";
$and .= ' AND v.empresa_id = ' . (int)$_SESSION['empresaid'] . ' ';

if (isset($_POST['tipo'])){
    $tipo = (int)$_POST['tipo'];
    if ($tipo != 0){
        switch($tipo){
            case 1:
                $tipopesquisadata = "datahoraentrada";
                break;
            case 2:
                $tipopesquisadata = "datahorasaida";
                break;
            case 3:
                $and.= " AND passagem = 1 ";
                break;
        }
    }
}

if (isset($_POST['usuarioid'])){
    $usuarioid = (int)$_POST['usuarioid'];
    if ($usuarioid != 0){
        $and .= " AND v.usuario_id = $usuarioid ";
    }
}

if (isset($_POST['datainicial']) && isset($_POST['datafinal'])){
    $datainicial = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$_POST['datainicial']) ? $_POST['datainicial'] : '';
    $datafinal = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$_POST['datafinal']) ? $_POST['datafinal'] : '';

    if ($datafinal == "" && $datainicial != ""){
        $atual = date('Y-m-d');
        $and .= " AND v.$tipopesquisadata BETWEEN '$datainicial' AND '$atual' "; 

    }else if ($datafinal != "" && $datainicial != ""){
        $and .= " AND v.$tipopesquisadata BETWEEN '$datainicial' AND '$datafinal' "; 
    }else if ($datafinal != "" && $datainicial == "") {
        $and .= " AND DATE(v.$tipopesquisadata) = '$datafinal' "; 
    }

}

if (isset($_POST['placa'])){
    $placa = preg_replace('/[^A-Z0-9]/', '', strtoupper((string)$_POST['placa']));
    if ($placa != ""){
        $and .= " AND v.placa LIKE '%$placa%' "; 
    }
}


$sql = "SELECT u.nome as usuario, em.nome as empresa, v.*, (SELECT COUNT(*) FROM pessoa p WHERE p.veiculoentrada_id = v.veiculo_id) as passageiros 
FROM veiculo v, empresa em, usuario u
WHERE v.empresa_id = em.empresa_id
AND v.usuario_id = u.usuario_id
$and
LIMIT 1000";


  $pdo = Conectar();  
  $stm = $pdo->prepare($sql);
  $stm->execute();
  $result = $stm->fetchAll(PDO::FETCH_ASSOC);

include $localizacao . "assets/topo.php"; 

function retornaData($data){
    $date = new DateTime($data);
    return $date->format('d/m/y H:i');
}
?>

<div class="container">
<table class="table table-sm table-borderless ">  
        <tbody>
            <tr>
            <th><img class="" src="<?=$localizacao;?>assets/img/logo.jpg" style="width:344px;height:88px;margin-top: 30px;"></th>
            <td><h1 style="float:right;font-size: 55px;  color: lightgrey; font-weight: bold; margin-top:40px; margin-right:60px;">Relatório</h1></td>      
            </tr>               
        </tbody>
    </table>
    <hr>
</div>

<div class="container">    
            <h5>Relatório Controle de Acesso</h5>            
</div>

<div class="container">    
    <table class="table">
    <thead>
        <tr>
        <th scope="col">#</th>
        <th scope="col">Placa</th>
        <th scope="col">Entrada</th>
        <th scope="col">Saída</th>
        <th scope="col">Passageiros</th>
        <th scope="col">Empresa</th>
        <th scope="col">Usuário</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result){
            foreach ($result as $item) {
                $passagem = (int)$item['passagem'];
                if ($passagem == 1){
                $saida = "Travessia";
                }else if ($item['datahorasaida'] == NULL){
                    $saida = "No Patio";
                }else{
                    $saida = retornaData($item['datahorasaida']);
                }
            ?>
        <tr>
        <th scope="row"><?=$item['veiculo_id'];?></th>
        <td><?=$item['placa'];?></td>        
        <td><?=retornaData($item['datahoraentrada']);?></td>
        <td><?=$saida;?></td>
        <td><?=$item['passageiros'];?></td>
        <td><?=$item['empresa'];?></td>
        <td><?=$item['usuario'];?></td>
        </tr>
        <?php } } else {?>
            <tr>
        <th scope="row">Sem resultado</th>
        </tr>
            <?php }?>
    </tbody>
    </table>           
</div>

<?php include $localizacao . "assets/rodape.php"; ?>
