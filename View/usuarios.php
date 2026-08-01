<?php
include_once __DIR__. '/../Templet/header.php';
 
 include_once __DIR__. '/../Models/class_usuario.php';
@$id_usuario = $_GET['id_usuario'];
$usuario = new Usuario();
$dado = $usuario->buscaUsuario($id_usuario);
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Usuários</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">

                        <div class="col-lg-12">
                             <?php if(isset($_SESSION['cadastro_usuario_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_usuario_erro'];?>
                                </div>
                                <?php unset($_SESSION['cadastro_usuario_erro']); } ?>

                                  <?php if(isset($_SESSION['cadastro_usuario_ja_existe'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_usuario_ja_existe'];?>
                                </div>
                                <?php unset($_SESSION['cadastro_usuario_ja_existe']); } ?>

                                  <?php if(isset($_SESSION['cadastro_usuario_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['cadastro_usuario_acerto'];?>
                                </div>
                                <?php unset($_SESSION['cadastro_usuario_acerto']); } ?>

                                <?php if(isset($_SESSION['atualiza_usuario_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_usuario_acerto'];?>
                                </div>
                                <?php unset($_SESSION['atualiza_usuario_acerto']); } ?>

                                 <?php if(isset($_SESSION['atualiza_usuario_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_usuario_erro'];?>
                                </div>
                                <?php unset($_SESSION['atualiza_usuario_erro']); } ?>

                                <?php if(isset($_SESSION['deleta_usuario_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_usuario_acerto'];?>
                                </div>
                                <?php unset($_SESSION['deleta_usuario_acerto']); } ?>

                                <?php if(isset($_SESSION['deleta_usuario_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_usuario_erro'];?>
                                </div>
                                <?php unset($_SESSION['deleta_usuario_erro']); } ?>

                                <?php if(isset($_GET['id_usuario'])){?>
                                <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Formulário para altera dados do usuário
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                 <form action="../Controller/controller_usuarios.php" method="post">
                                     <input type="hidden" class="form-control" name="id_usuario" value="<?= $dado['id_usuario'];?>">
                                      <div class="form-row">
                                        <div class="form-group col-md-4">
                                          <label>Usuário: </label>
                                          <input type="text" class="form-control" name="nome_usuario" value="<?= $dado['nome_usuario'];?>">
                                        </div>
                                        <div class="form-group col-md-3">
                                         <label>Cpf: </label>
                                          <input type="text" class="form-control" name="cpf_usuario" maxlength="11"  value="<?= $dado['cpf_usuario'];?>">
                                        </div>
                                      </div>
                                      <div class="form-group col-md-3">
                                         <label>E-mail: </label>
                                          <input type="text" class="form-control" name="email_usuario" value="<?= $dado['email_usuario'];?>">
                                        </div>
                                        <div class="form-group col-md-2">
                                         <label>Nível: </label>
                                          <select type="text" class="form-control" name="nivel_usuario">
                                            <option><?= $dado['nivel_usuario'];?></option>
                                            <option>Admin</option>
                                            <option>Usuário</option>
                                          </select>
                                        </div>
                                         <div class="form-group col-md-12">
                                         <label>Endereço: </label>
                                          <input type="text" class="form-control" name="endereco_usuario" value="<?= $dado['endereco_usuario'];?>">
                                        </div>
                                         <div class="form-group col-md-12">
                                         <label>Senha: </label>
                                          <input type="password" class="form-control" name="senha_usuario" required>
                                        </div>
                                       
                                        <div class="form-group col-md-4">
                                         <button name="atualiza_usuario" class="btn btn-primary"><i class="fa fa-save"></i> Salvar Alterações</button>
                                        </div>
                                    </form>
                                <?php }else{?>
                                     <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Formulário para cadastrar usuários
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                     <form action="../Controller/controller_usuarios.php" method="post">
                                      <div class="form-row">
                                        <div class="form-group col-md-4">
                                          <label>Usuário: *</label>
                                          <input type="text" class="form-control" name="nome_usuario">
                                        </div>
                                        <div class="form-group col-md-3">
                                         <label>Cpf: *</label>
                                          <input type="text" class="form-control" name="cpf_usuario" maxlength="11"  placeholder="Cpf apenas números">
                                        </div>
                                      </div>
                                      <div class="form-group col-md-3">
                                         <label>E-mail: *</label>
                                          <input type="text" class="form-control" name="email_usuario">
                                        </div>
                                        <div class="form-group col-md-2">
                                         <label>Nível: *</label>
                                          <select type="text" class="form-control" name="nivel_usuario">
                                            <option></option>
                                            <option>Admin</option>
                                            <option>Usuário</option>
                                          </select>
                                        </div>
                                         <div class="form-group col-md-12">
                                         <label>Endereço: </label>
                                          <input type="text" class="form-control" name="endereco_usuario">
                                        </div>
                                         <div class="form-group col-md-12">
                                         <label>Senha: *</label>
                                          <input type="password" class="form-control" name="senha_usuario">
                                        </div>
                                         <?php
                                       date_default_timezone_set('America/Sao_Paulo');
                                        $data_usuario = date('d-m-Y H:i:s');
                                        ?>
                                         <input type="hidden" class="form-control" name="data_usuario" value="<?= $data_usuario;?>">
                                        <div class="form-group col-md-4">
                                         <button name="cadastro_usuario" class="btn btn-primary"><i class="fa fa-save"></i> Salvar Cadastro</button>
                                        </div>
                                    </form>
                                <?php } ?>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Usuários
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <td>ID</td>
                                                    <th>Usuário</th>
                                                    <th>Cpf</th>
                                                    <th>E-mail</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once __DIR__. '/../Models/class_usuario.php';
                                                $usuario = new Usuario();
                                                $usurios = $usuario->listaUsuarios();
                                                foreach($usurios as $dados):
                                                    ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['id_usuario']?></td>
                                                    <td><?= $dados['nome_usuario']?></td>
                                                    <?php
                                                    $numCpf = $dados['cpf_usuario'];
                                                    $um     = substr($numCpf, 0, 3);
                                                    $dois   = substr($numCpf, 3, 3);
                                                    $tres   = substr($numCpf, 6, 3);
                                                    $quatro = substr($numCpf, 9, 2);
                                                    $listarCpf = "$um.$dois.$tres-$quatro";
                                                    ?>
                                                    <td><?= $listarCpf?></td>
                                                    <td><?= $dados['email_usuario']?></td>
                                                    <td  id="btn-tabela">
                                                        <button class="btn btn-info"  data-toggle="modal" data-target="#detalheModal<?= $dados['id_usuario']?>" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i></button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="detalheModal<?= $dados['id_usuario']?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header text-left" id="barra-modal">
                                                                    <h4 class="modal-title" id="myModalLabel">Dados do Usuário</h4>
                                                                </div>
                                                                <div class="modal-body text-left">
                                                                   <?php
                                                                    echo 'ID: '.$dados['id_usuario'].'<br>
                                                                        Usuário: '.$dados['nome_usuario'].'<br>
                                                                        Cpf: '.$listarCpf.'<br>
                                                                        E-mail: '.$dados['email_usuario'].'<br>
                                                                        Nível: '.$dados['nivel_usuario'].'<br>
                                                                        Endereço: '.$dados['endereco_usuario'].'<br>
                                                                        Cadastro: '.$dados['data_usuario'].'<br>
                                                                    ';
                                                                    ?><br>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-detalhe"><i class="fa fa-remove" ></i> </button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                        <a href="usuarios.php?id_usuario=<?= $dados['id_usuario'];?>">
                                                        <button class="btn btn-warning" id="btn-modal-tabela"><i class="fa fa-edit"></i></button></a>
                                                        <button class="btn btn-danger"  data-toggle="modal" data-target="#deleteModal<?= $dados['id_usuario']?>" id="btn-modal-tabela"><i class="fa fa-trash"></i></button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="deleteModal<?= $dados['id_usuario']?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/controller_usuarios.php?id_usuario=<?= $dados['id_usuario'];?>">
                                                                    <button type="button" class="btn btn-success"  id="btn-modal-delete"> <i class="fa  fa-thumbs-up" ></i> Sim</button></a>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-delete"><i class="fa fa-remove" ></i> Não</button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    
                    </div>
                    <!-- /.row -->
<?php
include_once __DIR__. '/../Templet/footer.php';
?>