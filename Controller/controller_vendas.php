<?php
session_start();
  include_once __DIR__. '/../App/conexao_pdo_db.php';
include_once __DIR__. '/../Models/class_vendas.php';

if(isset($_GET['id_venda'])){
$num_venda = $_GET['id_venda'];
    $sql = "DELETE FROM tb_pedidos_venda WHERE num_venda = '$num_venda'";
    $delete = $conexao->prepare($sql);
    $delete->execute();

if($delete == true){

if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_venda'])){
$id_venda = $_GET['id_venda'];
$venda = new Venda();
  if($venda->deletaVenda($id_venda)){
        $_SESSION['delete_venda_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/vendas.php');
}else{
    $_SESSION['delete_venda_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/vendas.php');
            }
        }
        }
    }
?>