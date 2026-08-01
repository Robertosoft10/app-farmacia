<?php
include_once __DIR__. '/../Templet/header.php';
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Vendas</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <?php if(isset($_SESSION['delete_venda_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['delete_venda_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['delete_venda_acerto']); } ?>

                                  <?php if(isset($_SESSION['delete_venda_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['delete_venda_erro'];?>
                                 </div>
                                <?php unset($_SESSION['delete_venda_erro']); } ?>
                            <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Vendas
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped  table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>Nº</th>
                                                    <th>Data</th>
                                                    <th>Valor</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once __DIR__. '/../Models/class_vendas.php';
                                                $venda = new Venda();
                                                $vendas = $venda->listaVendas();
                                                foreach($vendas as $dados):
                                                    ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['id_venda'];?></td>
                                                    <?php $dataBrasileira = date('d/m/Y H:i:s', strtotime($dados['data_venda']));?>
                                                    <td><?= $dataBrasileira;?></td>
                                                    <td>R$ <?= number_format($dados['valor'], 2, ',', '.');?></td>
                                                    <td  class="col-lg-3 text-right">
                                                        <a href="detalhe_venda.php?id_venda=<?= $dados['id_venda'];?>">
                                                        <button class="btn btn-info" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i></button></a>
                                                         <a href="nota.php?id_venda=<?= $dados['id_venda'];?>"  target="_blank">
                                                         <button class="btn btn-primary"><i class="fa fa-print"></i>  </button></a>
                                                          <button class="btn btn-danger" data-toggle="modal" data-target="#deleteModal<?= $dados['id_venda'];?>"><i class="fa fa-trash"></i>  </button>
                                      <!-- Modal -->
                                                    <div class="modal fade" id="deleteModal<?= $dados['id_venda'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/controller_vendas.php?id_venda=<?= $dados['id_venda'];?>">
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