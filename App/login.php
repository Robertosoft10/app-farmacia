<?php
session_start();
include_once __DIR__. '/../Models/class_usuario.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $usuario = new Usuario();
    if($usuario->login($_POST['nome_usuario'], $_POST['senha_usuario'])){
      $_SESSION['usuarioLogado'] = "Login efetuado com sucesso!";
        header('location: ../View/painel-home.php');
        exit();
    }else{
        $_SESSION['loginErro'] = "Falha! Usuário ou senha invalido";
        header('location: /../app-farmacia/index.php');
        exit();
    }
}
?>