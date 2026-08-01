<?php
include_once __DIR__. '/../Templet/header.php';
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Perfil do Usuário</h3>  
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="panel panel-success">
                                <div class="panel-heading"  id="barra-formulario-e-tabela">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-user fa-5x"></i>
                                        </div>
                                        
                                    </div>
                                </div>
                                <?php if($_SESSION['nivel_usuario'] == 'Admin') { ?>
                                    <div class="panel-footer" id="perfil-usuario">
                                       ID: <?= $_SESSION['id_usuario'];?><br>
                                       Usuário: <?= $_SESSION['nome_usuario'];?><br>
                                       <?php
                                        $cpf = $_SESSION['cpf_usuario'];

                                        $um     = substr($cpf, 0, 3);
                                        $dois   = substr($cpf, 3, 3);
                                        $tres   = substr($cpf, 6, 3);
                                        $quatro = substr($cpf, 9, 2);

                                        $cpf_formatado = "$um.$dois.$tres-$quatro";
                                        ?>
                                         Cpf: <?= $cpf_formatado;?><br>
                                      E-mail:  <?= $_SESSION['email_usuario'];?><br>
                                       Nível: <?= $_SESSION['nivel_usuario'];?><br>
                                      Endereço:  <?=  $_SESSION['endereco_usuario'];?><br>
                                      <?php } else { 
                                        echo '<div class="alert alert-danger" role="alert">
                                        Esta página é excluva para usuários ADMINSTRADOR para mais informações consultar usuário ADMIN
                                        </div>';
                                            }
                                            ?>
                                        <div class="clearfix"></div>
                                    </div>
                            </div>
                        </div>
                    <!-- /.row -->
<?php
include_once __DIR__. '/../Templet/footer.php';
?>