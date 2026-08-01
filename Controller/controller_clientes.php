<?php
session_start();
include_once __DIR__. '/../App/conexao_pdo_db.php';
include_once __DIR__. '/../Models/class_cliente.php';
if(isset($_POST['cadastro_cliente'])){
if (empty($_POST['nome_cliente']) || empty($_POST['cpf_cliente']) || empty($_POST['endereco_cliente'])) {
     $_SESSION['cadastro_cliente_erro'] = "Erro cadastro não realizado! Preencha todos os campos obrigatórios *";
     header('location: ../View/clientes.php');
     exit();
}

$cpf_cliente = $_POST['cpf_cliente'];
$sql = "SELECT cpf_cliente FROM tb_clientes WHERE cpf_cliente  LIKE '$cpf_cliente'";
$busca = $conexao->prepare($sql);
$busca->execute();  
$resultados = $busca->fetch(PDO::FETCH_ASSOC);
if (!empty($resultados)) {
     $_SESSION['cliente_dados_ja_existe'] = "Erro cadastro não realizado! Cpf  informado já possui cadastro neste banco de dados";
      header('location: ../View/clientes.php');
     exit();
} else {
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $cliente = new Cliente();
        $criar = $cliente->novo_cliente($_POST['nome_cliente'],  $_POST['cpf_cliente'],  $_POST['endereco_cliente'], $_POST['cidade_cliente'], $_POST['fone_cliente'], $_POST['data_cliente']);
        if($criar == true){
            $_SESSION['cadastro_cliente_acerto'] = "Cadastro realizado com sucesso!";
        header('location: ../View/clientes.php');
    }
    }
  
    } 
}

if(isset($_POST['atualizar_cliente'])){
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_cliente'])){
    $cliente = new Cliente();
    $atualiza = $cliente->atualizaCliente($_POST['id_cliente'], $_POST['nome_cliente'],  $_POST['cpf_cliente'],  $_POST['endereco_cliente'], $_POST['cidade_cliente'], $_POST['fone_cliente']);
    if($atualiza == true){
        $_SESSION['atualiza_cliente_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/clientes.php');
}else{
    $_SESSION['atualiza_cliente_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/clientes.php');
}
}
}
if(isset($_GET['id_cliente'])){
  $cliente = $_GET['id_cliente'];
  
$sql = "SELECT * FROM tb_vendas WHERE cliente = '$cliente'";
$busca = $conexao->query($sql);
while($dado = $busca->fetch(PDO::FETCH_ASSOC)){
  $id_venda = $dado['id_venda'];
 $cliente = null;

 $sql = "UPDATE tb_vendas SET cliente=:cliente WHERE id_venda = :id_venda";
$atualiza = $conexao->prepare($sql);
$atualiza->bindParam("id_venda", $id_venda);
$atualiza->bindParam("cliente", $cliente);
$atualiza->execute();
}
include_once '../Models/class_cliente.php';
if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_cliente'])){
$id_cliente = $_GET['id_cliente'];
$cliente = new Cliente();
  if($cliente->deletaCliente($id_cliente)){
        $_SESSION['deleta_cliente_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/clientes.php');
}else{
    $_SESSION['deleta_cliente_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/clientes.php');
}
}
}
?>