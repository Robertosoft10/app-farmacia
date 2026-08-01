<?php
session_start();
include_once __DIR__. '/../App/conexao_pdo_db.php';
include_once __DIR__. '/../Models/class_produto.php';
if(isset($_POST['cadastro_produto'])){
if (empty($_POST['nome_produto']) || empty($_POST['preco_custo']) || empty($_POST['preco_venda']) || empty($_POST['quantidade']) || empty($_POST['unidade']) || empty($_POST['descricao'])) {
     $_SESSION['cadastro_produto_erro'] = "Erro cadastro não realizado! Preencha todos os campos obrigatórios *";
     header('location: ../View/produtos.php');
     exit();
}
$codigo_barra = $_POST['codigo_barra'];
$sql = "SELECT codigo_barra FROM tb_produtos WHERE codigo_barra  LIKE '$codigo_barra'";
$busca = $conexao->prepare($sql);
$busca->execute();  
$resultados = $busca->fetch(PDO::FETCH_ASSOC);
if (!empty($resultados)) {
     $_SESSION['produto_dados_ja_existe'] = "Erro cadastro não realizado! Código de barra informado já possui cadastro neste banco de dados";
        header('location: ../View/produtos.php');
     exit();
} else {
   if($_SERVER["REQUEST_METHOD"] == "POST"){
    $produto = new Produto();
    $criar = $produto->novo_produto($_POST['nome_produto'],  $_POST['codigo_barra'],  $_POST['preco_custo'], $_POST['preco_venda'], $_POST['quantidade'], $_POST['unidade'], $_POST['descricao'], $_POST['data_produto']);
    if($criar == true){
        $_SESSION['cadastro_produto_acerto'] = "Cadastro realizado com sucesso!";
    header('location: ../View/produtos.php');
            }
        }
    }
}
if(isset($_POST['atualizar_produto'])){
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_produto'])){
    $produto = new Produto();
    $atualiza = $produto->atualizaProduto($_POST['id_produto'], $_POST['nome_produto'], $_POST['codigo_barra'], $_POST['preco_custo'], $_POST['preco_venda'], $_POST['quantidade'], $_POST['unidade'], $_POST['descricao']);
    if($atualiza == true){
        $_SESSION['atualiza_produto_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/produtos.php');
}else{
    $_SESSION['atualiza_produto_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/produtos.php');
}
}
}
if(isset($_POST['atualizar_produto_quantia'])){
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_produto'])){
    $produto = new Produto();
    $atualiza = $produto->atualizaProdutoQuantia($_POST['id_produto'], $_POST['quantidade']);
    if($atualiza == true){
        $_SESSION['atualiza_produto_quantia_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/produtos.php');
}else{
    $_SESSION['atualiza_produto_quantia_acerto_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/produtos.php');
}
}
}
if(isset($_GET['id_produto'])){
  $produto = $_GET['id_produto'];
  
 $sql = "DELETE FROM tb_pedidos_venda WHERE produto = :produto";
$delete = $conexao->prepare($sql);
$delete->bindParam("produto", $produto);
$delete->execute();

if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_produto'])){
$id_produto = $_GET['id_produto'];
$produto = new Produto();
  if($produto->deletaProduto($id_produto)){
        $_SESSION['deleta_produto_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/produtos.php');
}else{
    $_SESSION['deleta_produto_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/produtos.php');
}
}
}
?>