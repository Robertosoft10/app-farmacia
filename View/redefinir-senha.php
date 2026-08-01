<?php
 session_start();
require_once __DIR__.  '/../App/conexao_pdo_db.php';

$email_usuario = $_POST['email_usuario'];
$sql = $conexao->prepare("SELECT id_usuario, nome_usuario FROM tb_usuarios WHERE email_usuario = ?");
$sql->execute([$email_usuario]);
?>
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>Sys-Farmácia</title>

        <!-- Bootstrap Core CSS -->
        <link href="../Components/css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../Components/css/metisMenu.min.css" rel="stylesheet">

        <!-- DataTables CSS -->
        <link href="../Components/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../Components/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../Components/css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../Components/css/font-awesome.min.css" rel="stylesheet" type="text/css">
         <link href="../Components/style.css" rel="stylesheet" type="text/css">
    </head>

    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel">
                        <div class="panel-body text-center" id="logo-index">
                            <i class="fa  fa-user-md" id="icon-index"></i><br>
                         <small id="logo1-index">Sys </small><small id="logo2-index">Farmácia </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-success">
                        <div class="panel-heading text-center" id="barra-login">
                         Recuperar Senha
                        </div>
                        <div class="panel-body text-center">
                            <form action="../Controller/controller_usuarios.php" method="post">
                                  <?php
                                        if($sql->rowCount() > 0){
                                            $dados = $sql->fetch(PDO::FETCH_ASSOC);
                                            ?>
                                            <div class="alert alert-success" role="alert">
                                            Registro encontrado 
                                            </div>
                                            <div class="form-row">
                                            <div class="form-group">
                                         <label>Usuário </label>
                                          <input type="text" class="form-control"  value="<?= $dados['nome_usuario'];?>" disabled> 
                                        </div>
                                         <input type="hidden" class="form-control" name="id_usuario" value="<?= $dados['id_usuario'];?>">
                                        <div class="form-group">
                                         <label>Digite a nova senha </label>
                                          <input type="password" class="form-control" name="senha_usuario" >
                                        </div>
                                        <div class="form-group">
                                         <button name="redefinir_senha" class="btn btn-primary col-md-12"><i class="fa fa-save"></i> Salvar</button>
                                        
                                        </div>
                                        <br>
                                         <hr>
                                         <a href="/../app-farmacia/index.php" id="link-cadastro-index"><i class="fa fa-mail-reply"></i> Voltar</a>
                                    </form>
                                          <?php } else {
                                            echo ' <div class="alert alert-danger" role="alert">
                                           Não foi encontrado nenhum registro para este e-mail!
                                            </div>';
                                            echo '<a href="/../app-farmacia/index.php" id="link-cadastro-index"><i class="fa fa-mail-reply"></i> Voltar</a>';
                                        }
                               ?>
                                     
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- jQuery -->
        <script src="../Components/js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../Components/js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../Components/js/metisMenu.min.js"></script>

        <!-- DataTables JavaScript -->
        <script src="../Components/js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../Components/js/dataTables/dataTables.bootstrap.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../Components/js/startmin.js"></script>

        <!-- Page-Level Demo Scripts - Tables - Use for reference -->
        <script>
            $(document).ready(function () {
                $('#dataTables-example').DataTable({
                    responsive: true
                });
            });
        </script>