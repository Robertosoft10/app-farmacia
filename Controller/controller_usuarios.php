<?php
session_start();
include_once __DIR__. '/../App/conexao_pdo_db.php';
include_once __DIR__. '/../Models/class_usuario.php';
if(isset($_POST['cadastro_usuario_inicio'])){
if (empty($_POST['nome_usuario']) || empty($_POST['cpf_usuario']) || empty($_POST['email_usuario']) || empty($_POST['senha_usuario'])) {
     $_SESSION['usuario_inicial_erro'] = "Erro cadastro não realizado!<br> Preencha todos os campos obrigatórios *";
      header('location: ../View/usuario-inicial.php');
     exit();
}

$cpf_usuario = $_POST['cpf_usuario'];
$email_usuario = $_POST['email_usuario'];
$sql = "SELECT cpf_usuario, email_usuario FROM tb_usuarios WHERE cpf_usuario  LIKE '$cpf_usuario'  OR email_usuario  LIKE '$email_usuario'";
$busca = $conexao->prepare($sql);
$busca->execute();  
$resultados = $busca->fetch(PDO::FETCH_ASSOC);
if (!empty($resultados)) {
     $_SESSION['usuario_dados_ja_existe'] = "Erro cadastro não realizado!<br> Cpf ou e-mail informado já possui cadastro neste banco de dados";
      header('location: ../View/usuario-inicial.php');
     exit();
} else {
    if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = new Usuario();
    $criar = $usuario->novoUsuario($_POST['nome_usuario'], $_POST['cpf_usuario'], $_POST['email_usuario'], $_POST['nivel_usuario'], $_POST['endereco_usuario'], $_POST['senha_usuario'], $_POST['data_usuario']);
    if($criar == true){
        $_SESSION['usuario_inicial_ok'] = "Cadastro realizado com sucesso!";
        header('location: /../app-farmacia/index.php');
        }
    }
  
    } 
}
if(isset($_POST['cadastro_usuario'])){
if (empty($_POST['nome_usuario']) || empty($_POST['cpf_usuario']) || empty($_POST['email_usuario']) || empty($_POST['senha_usuario'])) {
     $_SESSION['cadastro_usuario_erro'] = "Erro cadastro não realizado! Preencha todos os campos obrigatórios *";
      header('location: ../View/usuarios.php');
     exit();
}

$cpf_usuario = $_POST['cpf_usuario'];
$email_usuario = $_POST['email_usuario'];
$sql = "SELECT cpf_usuario, email_usuario FROM tb_usuarios WHERE cpf_usuario  LIKE '$cpf_usuario'  OR email_usuario  LIKE '$email_usuario'";
$busca = $conexao->prepare($sql);
$busca->execute();  
$resultados = $busca->fetch(PDO::FETCH_ASSOC);
if (!empty($resultados)) {
     $_SESSION['cadastro_usuario_ja_existe'] = "Erro cadastro não realizado! Cpf ou e-mail informado já possui cadastro neste banco de dados";
      header('location: ../View/usuarios.php');
     exit();
} else {
    if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = new Usuario();
    $criar = $usuario->novo_usuario($_POST['nome_usuario'], $_POST['cpf_usuario'], $_POST['email_usuario'], $_POST['nivel_usuario'], $_POST['endereco_usuario'], $_POST['senha_usuario'], $_POST['data_usuario']);
    if($criar == true){
        $_SESSION['usuario_inicial_ok'] = "Cadastro realizado com sucesso!";
        header('location: ../View/usuarios.php');
        }
    }
  
    }
}
 
if(isset($_POST['atualiza_usuario'])){
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'])){
    $usuario = new Usuario();
    $atualiza = $usuario->atualizaUsuario($_POST['id_usuario'], $_POST['nome_usuario'], $_POST['cpf_usuario'], $_POST['email_usuario'], $_POST['nivel_usuario'], $_POST['endereco_usuario'], $_POST['senha_usuario']);
    if($atualiza == true){
        $_SESSION['atualiza_usuario_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/usuarios.php');
}else{
    $_SESSION['atualiza_usuario_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/usuarios.php');
}
}
}
if(isset($_POST['redefinir_senha'])){
    if (empty($_POST['id_usuario']) || empty($_POST['senha_usuario'])) {
     $_SESSION['redefin_senha_usuario_erro'] = "Falha! Senha não atuazlizada!";
      header('location: /../app-farmacia/index.php');
     exit();
}
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'])){
    $usuario = new Usuario();
    $atualiza = $usuario->redefiniSenha($_POST['id_usuario'], $_POST['senha_usuario']);
    if($atualiza == true){
        $_SESSION['redefin_senha_usuario'] = "Senha atualizada com sucesso! <br> Pode acessar o sistema";
      header('location: /../app-farmacia/index.php');
}else{
    $_SESSION['redefin_senha_usuario_erro'] = "Falha! Senha não atuazlizada!";
      header('location: /../app-farmacia/index.php');
}
}
}
if(isset($_GET['id_usuario'])){
  $id_usuario = $_GET['id_usuario'];
  $usuario = new Usuario();
  if($usuario->deletaUsuario($id_usuario)){
     $_SESSION['deleta_usuario_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/usuarios.php');
}else{
    $_SESSION['deleta_usuario_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/usuarios.php');
}
}
?>