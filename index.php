<?php 
$localizacao = "";
include $localizacao . "assets/sessao.php";
include "api/PDOconectar.php";

if (isset($_POST['clienteid']) && isset($_POST['veiculoid'])){
  $tempClienteId = (int)$_POST['clienteid'];
  $tempVeiculoId = (int)$_POST['veiculoid'];
  $pdo = Conectar();
  $sql = 'UPDATE pessoa p INNER JOIN veiculo v ON v.veiculo_id = :veiculo_id SET p.veiculosaida_id = :veiculo_id WHERE p.pessoa_id = :pessoa_id AND p.empresa_id = :empresa_id AND v.empresa_id = :empresa_id';
  $stm = $pdo->prepare($sql);
  $stm->execute([':veiculo_id' => $tempVeiculoId, ':pessoa_id' => $tempClienteId, ':empresa_id' => (int)$_SESSION['empresaid']]);
  $pdo = null;
}

$empresaid = (int)$_SESSION["empresaid"];
$usuarioid = (int)$_SESSION["usuarioid"];

include "assets/topo.php";
?>
<style>
  body{
    background-color: #f5f5f5;
  }
  .card{
    background-color: #f5f5f5;
  }
  .isinvalid{    border-color: #dc3545;
    padding-right: calc(1.5em + .75rem);
    background-image: url(data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e);
    background-repeat: no-repeat;
    background-position: right calc(.375em + .1875rem) center;
    background-size: calc(.75em + .375rem) calc(.75em + .375rem);
  }
  .hide{
    display:none;
  }
  </style>
<!-- 
*******************  
******INDEX******** 
******************* 
-->
<div class="container" style="height: 100vh; padding:0;">
 <div class="card"  style="height: 80vh;">
   <div class="card-body">
     <form action="" method="GET">
     <input class="form-control form-control-lg mt-5" id="textoPlaca" name="placa" style="text-transform: uppercase;" type="text" placeholder="placa" autocomplete="off" maxlength="7">
     <div class="container mt-4" id="radioSelect">
        <input type="radio" class="btn-check" name="options-outlined" id="entrada" autocomplete="off" checked>
        <label class="btn btn-lg btn-outline-success" for="entrada"><img src="<?=$localizacao;?>assets/img/icon/entrada.png"> Entrada</label>
        <?php if ($empresaid == 1){ ?>
        <input type="radio" class="btn-check" name="options-outlined" id="passagem" autocomplete="off">
        <label class="btn btn-lg btn-outline-warning" for="passagem"><img src="<?=$localizacao;?>assets/img/icon/saida.png"> Passagem</label>
        <?php } ?>
    </div>
    <div class="container mt-4">
    <input type="button" class="btn-check" onclick="atualizaVeiculosPatio();" id="saida" autocomplete="off" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
        <label class="btn btn-lg btn-outline-danger " for="saida"><img src="<?=$localizacao;?>assets/img/icon/saida2.png"> Saída</label>
    </div>
   
    </div>
   <div class="d-flex justify-content-center">
        <button type="button" onclick="novoCarro();" class="btn btn-sm btn-success mb-2" style="height: 10vh;width: 50vw;"> Registrar </button>
   </div>
 </form>
 </div>

</div><!-- Container -->

<footer class="bg-light text-center text-lg-start">
  <!-- Copyright -->
  
  <div class="text-center p-5" style="background-color: rgba(0, 0, 0, 0.2);">
  <a href="login.php?logout=1" class="btn btn-warning float-end">Logout</a>
  <?=htmlspecialchars((string)$_SESSION['nome'], ENT_QUOTES, 'UTF-8');?>
  </div>
  <!-- Copyright -->
</footer>

<!-- 
*******************  
******CANVAS******* 
******************* 
-->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Veículos no Pátio</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" style="padding:0;">
  <!-- Inicio Acordeon -->  
  <ul class="accordion" id="accordionExample"  style="padding-left: 0;">
    <!--  ******ATUALIZA VEICULOS NO PATIO AQUI*******   -->     
  </ul>
  </div>
</div>
<!-- 
*******************  
******MODAL******** 
******************* 
-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"  style="height: 100%;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Adiciona Passageiros</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding: 0;">
        <div class="card">
            <div class="card-body" style="padding: 0;">
            <input class="form-control form-control-lg mb-2" id="passageironome" type="text" style="text-transform: uppercase;" placeholder="NOME"  autocomplete="off" maxlength="150">
            <input class="form-control form-control-lg mb-2" id="passageirocpf" type="number" placeholder="CPF"  autocomplete="off" maxlength="14">
            <input class="form-control form-control-lg mb-2" id="passageirorg" type="number" placeholder="RG"  autocomplete="off" maxlength="15">
            </div>
            <button class="btn btn-success mb-2" onclick="incluiPassageiro();">Incluir</button>
        </div>

        <ul style="padding-left: 0;" id="passageiros">
          <!-- LISTA DE PASSAGEIROS -->          
        </ul>
        <input type="hidden" id="idVeiculo" value="0">
        <input type="hidden" id="somentePassagem" value="0">
      </div>
      <div class="modal-footer">        
        <button type="button" class="btn btn-primary" onclick="registraPassageiros();">Registrar</button>
      </div>
    </div>
  </div>
</div>

<div class="hide" id="selectVeiculosPatio">
        
</div>
<!-- 
*******************  
******SCRIPTS****** 
******************* 
-->
<script type="text/javascript">
function atualizaVeiculosPatio(){
  $("#accordionExample").html('');
  postData('<?=$localizacao;?>api/pesquisa/veiculos.php', {})
        .then(data => { 
          var selectVeiculos = "";
          selectVeiculos += '<select name="veiculoid" class="form-select-sm" onchange="this.form.submit()">';         
          selectVeiculos += '<option selected disabled>Selecione</option>';
          $.each(data, function() {             
            $("#accordionExample").append(retornaVeiculos(this.placa, this.veiculo_id, this.datahoraentrada));
            selectVeiculos += '<option value="'+this.veiculo_id+'">'+this.placa+'</option>';
          });//final foreach 
          selectVeiculos += '</select>';
          $("#selectVeiculosPatio").html('');
          $("#selectVeiculosPatio").html(selectVeiculos);
        })
        .catch(error => {
          alert('Erro na conexão');
          console.log(error);
      });     
}

function registraPassageiros(){
  var $dataRows= $("#passageiros li"); 
  var idVeiculo = $("#idVeiculo").val();
  var passagem = $("#somentePassagem").val();

  var obj = {};
  var count = 1;
  $dataRows.each(function() { //Passa por todas as linhas da tabela.
        var nome = $(this).find('.col0').val();
        var cpf = $(this).find('.col1').val(); //idproduto-> produtoid.val() quantidade->quantidade.val() valor->valor.val().replace(',','.')
        var rg = $(this).find('.col2').val();       //$('#cliente_id').val(); -> cliente_id $('#orcamento_id').val();->orcamento_id
        obj[count] = {nome : nome, cpf: cpf, rg:rg}; 
        count++;              
  }); 

postData('<?=$localizacao;?>api/cadastro/passageiros.php', { veiculoid: idVeiculo, passagem: passagem, passageiros: obj })
        .then(data => {          
          $('#exampleModal').modal('hide');         
        })
        .catch(error => {
          alert('Erro na conexão');
          console.log(error);
      });
console.log(obj);
}

function removePassageiro(linha){
  $(linha).closest('li').remove();
}

function incluiPassageiro(){
  $("#passageironome").attr('class', 'form-control form-control-lg mb-2');
  $("#passageirocpf").attr('class', 'form-control form-control-lg mb-2');
  $("#passageirorg").attr('class', 'form-control form-control-lg mb-2');

 var nome = $("#passageironome").val().toUpperCase();
 var cpf = $("#passageirocpf").val();
 var rg = $("#passageirorg").val();

if (nome.length > 3){
  if (cpf.length == 0 && rg.length == 0){
    $("#passageirocpf").attr('class', 'form-control form-control-lg mb-2  is-invalid');
     $("#passageirorg").attr('class', 'form-control form-control-lg mb-2  is-invalid');
  }else{
  $("#passageironome").val("");
  $("#passageirocpf").val("");
  $("#passageirorg").val("");

  $("#passageiros").append(retornaPassageiro(nome, cpf, rg));
  }

  }else{
    $("#passageironome").attr('class', 'form-control form-control-lg mb-2  is-invalid');
  }
}
function modalMudaVeiculos(id){
var selectHtml = $("#selectVeiculosPatio").html();
$("#button"+id).html(selectHtml);

}

function novoCarro(altera = 0){
  if (altera == 0){//Função para incluir do txt de entrada de placa
      $("#textoPlaca").attr('class', 'form-control form-control-lg mt-4');
      var placaIncluir = $("#textoPlaca").val().toUpperCase();
    
    if (placaIncluir.length > 6){

      $("#placaIncluir").val("");
      
      $("#passageiros").html("");
      var entrada = 1;
      $("#somentePassagem").val("1");
      var val = $("#entrada:checked").val();
        if(val == "on"){
        $("#somentePassagem").val("0");
        entrada = 0;
      }

          postData('<?=$localizacao;?>api/cadastro/veiculo.php', { placa: placaIncluir, passagem: entrada })
            .then(data => {               
              $("#idVeiculo").val(data.idveiculo);         
            })
            .catch(error => {
              alert('Erro na conexão');
              console.log(error);
          });

          postData('<?=$localizacao;?>api/pesquisa/passageirosdoveiculo.php', { placa : placaIncluir })
            .then(data => {          
              $.each(data, function() {             
                $("#passageiros").append(retornaPassageiro(this.nome, this.cpf, this.rg));
              });//final foreach 
            })
            .catch(error => {
              console.log(error);
          });

          $("#textoPlaca").val('');
          $('#exampleModal').modal('show');   
    }else{
      $("#textoPlaca").attr('class', 'form-control form-control-lg mt-4 is-invalid'); 
    }
  }else{//Função para alterar algum que já está incluído

  }
}

function atualizaPassageiros(veiculoid){
  $("#ul"+veiculoid).html('');
  postData('<?=$localizacao;?>api/pesquisa/passageiros.php', { veiculoid : veiculoid })
        .then(data => {          
          $.each(data, function() {             
            $("#ul"+veiculoid).append(retornaPassageirosPatio(this.nome, this.pessoa_id));
          });//final foreach 
        })
        .catch(error => {
          alert('Erro na conexão');
          console.log(error);
      });
}

function registrarSaida(id){
  postData('<?=$localizacao;?>api/registrasaida.php', { veiculoid : id })
        .then(data => {   
         atualizaVeiculosPatio();
        })
        .catch(error => {
          alert('Erro na conexão');
          console.log(error);
      });
}

function retornaPassageiro(nome, cpf = "", rg = ""){
 nome = escapeHtml(nome); cpf = escapeAttribute(cpf); rg = escapeAttribute(rg);
 var retorno = "";
 retorno += '<li class="card">';
 retorno += '<div class="card-body">';
 retorno += nome;
 retorno += '<button class="btn float-end btn-sm btn-danger" onclick="removePassageiro(this);">Remover</button>';
 retorno += '</div>'; 
 retorno +='<input type="hidden" class="col0" value="'+nome+'">';   
 retorno +='<input type="hidden" class="col1" value="'+cpf+'">';   
 retorno +='<input type="hidden" class="col2" value="'+rg+'">';     
 retorno += '</li>';
 return retorno;
}

function retornaPassageirosPatio(nome, id){
  nome = escapeHtml(nome);
  var retorno = "";
  retorno +='<li class="card">';
  retorno +='<form action="" method="POST">';
  retorno +='<input type="hidden" name="clienteid" value="'+id+'">';
  retorno +='<div class="card-body">';
  retorno += nome;
  retorno +='<span id="button'+id+'" style="float:right;">';
  retorno +='<button class="btn float-end btn-sm btn-secondary" onclick="modalMudaVeiculos('+id+');">Mover</button>';
  retorno +='</span>';
  retorno +='</div>';
  retorno +='</form>';
  retorno +='</li>';
  return retorno;
}

function retornaVeiculos(placa, id, entrada){
 placa = escapeHtml(placa);
 var retorno = "";
 var passageiros = "";
 retorno += '<li class="accordion-item">';
 retorno += '<h2 class="accordion-header" id="heading'+id+'">';
 retorno += '<button onclick="atualizaPassageiros('+id+');" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse'+id+'" aria-expanded="false" aria-controls="collapseOne">';
 retorno += '<strong>'+placa+'</strong>';
 retorno += '<span style="margin-left: 15px;">';
 retorno += convertMysqldate(entrada);
 retorno += '</span>';
 retorno += '</button>';
 retorno += '</h2>';
 retorno += '<div id="collapse'+id+'" class="accordion-collapse collapse" aria-labelledby="heading'+id+'" >';
 retorno += '<div class="accordion-body mb-3" style="padding:0;">';
 retorno += '<ul style="padding-left: 0;" id="ul'+id+'">';
 retorno += passageiros;    
 retorno += '</ul>';
 retorno += '<div class="d-flex justify-content-center">';
 retorno += '<button class="btn mt-3 btn-primary" onclick="registrarSaida('+id+');">Registrar Saída</button>';
 retorno += '</div>'; 
 retorno += '</div>';
 retorno += '</div>';
 retorno += '</li>';

return retorno;
}
function convertMysqldate(dateStr) {    
            var t = dateStr.split(/[- :]/);
            var monthNames = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun",
                "Jul", "Ago", "Set", "Out", "Nov", "Dez"];
            var year = t[0];
            var month =t[1];
            var day = t[2];
            var hour = t[3];
            var minute = t[4];
            var seconds = t[5];
            
            return (hour + ':' + minute +' ' + day + '/' + month);
}

function escapeHtml(value) {
  return String(value).replace(/[&<>'"]/g, function(character) {
    return {'&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'}[character];
  });
}
function escapeAttribute(value) { return escapeHtml(value); }


async function postData(url = '', data = {}) {  const response = await fetch(url, {    method: 'POST',mode: 'cors',cache: 'no-cache', credentials: 'same-origin',headers: {'Content-Type': 'application/json'  }, redirect: 'follow',
    referrerPolicy: 'no-referrer', body: JSON.stringify(data) }); return response.json();}

</script>
<?php include "assets/rodape.php"; ?>
