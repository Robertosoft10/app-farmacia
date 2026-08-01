<?php
include_once __DIR__. '/../Templet/header.php';

?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Inicio</h3>
                             <?php if(isset($_SESSION['usuarioLogado'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['usuarioLogado'];?>
                                </div>
                                <?php unset($_SESSION['usuarioLogado']); } ?>

                                 <?php if(isset($_SESSION['backup'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['backup'];?>
                                </div>
                                <?php unset($_SESSION['backup']); } ?>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="col-lg-12 col-md-12 text-center" id="bem-vindo">
                        Bem Vindo(a)!<br>
                       <i class="fa  fa-medkit" id="icon-index"></i>  <small id="logo1-index">App </small><small id="logo2-index">Farmácia </small>
                        </div>
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-barcode fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div>Produtos</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="produtos.php">
                                    <div class="panel-footer">
                                        <span class="pull-left">Listar</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-users fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div>Clientes</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="clientes.php">
                                    <div class="panel-footer">
                                        <span class="pull-left">listar</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-yellow">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-shopping-cart fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div>Vendas</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="vendas.php">
                                    <div class="panel-footer">
                                        <span class="pull-left">Listar</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-red">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-user fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div>Frente de Caixa</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="frente-caixa.php">
                                    <div class="panel-footer">
                                        <span class="pull-left">Acessar</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                         </div>
                            <div class="col-lg-8">
                            <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de vendas / dia atual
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
                                                include_once '../App/conexao_pdo_db.php';
                                                date_default_timezone_set('America/Sao_Paulo');
                                                $dataInicio = date('Y-m-d');
                                                $dataFim  = date('Y-m-d');
                                              $sql = "SELECT * FROM tb_vendas WHERE DATE(data_venda) BETWEEN '$dataInicio' AND '$dataFim'";
                                              $lista = $conexao->query($sql);
                                                while ($dados = $lista->fetch(PDO::FETCH_ASSOC)):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['id_venda'];?></td>
                                                      <?php $dataBrasileira = date('d/m/Y H:i:s', strtotime($dados['data_venda']));?>
                                                    <td><?= $dataBrasileira;?></td>
                                                    <td>R$ <?= number_format($dados['valor'], 2, ',', '.');?></td>
                                                    <td  class="col-lg-1">
                                                        <a href="detalhe_venda.php?id_venda=<?= $dados['id_venda'];?>">
                                                        <button class="btn btn-info" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i></button></a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <?php
                         date_default_timezone_set('America/Sao_Paulo');
                            $dataInicio = date('Y-m-d');
                            $dataFim  = date('Y-m-d');
                          $sql = "SELECT COUNT(pagamento) AS total_d FROM tb_vendas  WHERE pagamento='Dinheiro' AND DATE(data_venda) BETWEEN '$dataInicio' AND '$dataFim'";
                             $lista = $conexao->prepare($sql);
                             $lista->execute();

                         // Obter resultado
                         $resultado = $lista->fetch(PDO::FETCH_ASSOC);
                         $total_d = $resultado['total_d'] ?? 0;
                         ?>
                                <script>
                                var totalDinheiro = "<?php echo $total_d; ?>"
                                </script>
                                <?php
                                // Cartão
                                date_default_timezone_set('America/Sao_Paulo');
                                   $dataInicio = date('Y-m-d');
                                  $dataFim  = date('Y-m-d');
                                $sql = "SELECT COUNT(pagamento) AS total_c FROM tb_vendas  WHERE pagamento='Cartão' AND DATE(data_venda) BETWEEN '$dataInicio' AND '$dataFim'";
                                $lista = $conexao->prepare($sql);
                                $lista->execute();

                              // Obter resultado
                              $resultado = $lista->fetch(PDO::FETCH_ASSOC);
                              $total_c = $resultado['total_c'] ?? 0;
                              ?>
                              <script>
                              var totalCartao = "<?php echo $total_c; ?>"
                              </script>
                              <?php
                              // Cartão
                              date_default_timezone_set('America/Sao_Paulo');
                                 $dataInicio = date('Y-m-d');
                                  $dataFim  = date('Y-m-d');
                              $sql = "SELECT COUNT(pagamento) AS total_p FROM tb_vendas  WHERE pagamento='Pix' AND DATE(data_venda) BETWEEN '$dataInicio' AND '$dataFim'";
                              $lista = $conexao->prepare($sql);
                              $lista->execute();

                            // Obter resultado
                            $resultado = $lista->fetch(PDO::FETCH_ASSOC);
                            $total_p = $resultado['total_p'] ?? 0;
                            ?>
                            <script>
                              var totalPix = "<?php echo $total_p; ?>"
                              </script>
                               <?php
                              // Cartão
                              date_default_timezone_set('America/Sao_Paulo');
                                 $dataInicio = date('Y-m-d');
                                  $dataFim  = date('Y-m-d');
                              $sql = "SELECT COUNT(pagamento) AS total_o FROM tb_vendas  WHERE pagamento='Outro' AND DATE(data_venda) BETWEEN '$dataInicio' AND '$dataFim'";
                              $lista = $conexao->prepare($sql);
                              $lista->execute();

                            // Obter resultado
                            $resultado = $lista->fetch(PDO::FETCH_ASSOC);
                            $total_o = $resultado['total_o'] ?? 0;
                            ?>
                            <script>
                              var totalOutro = "<?php echo $total_o; ?>"
                              </script>
                        <div class="col-lg-4">
                            <div class="panel panel-success">
                                <div class="panel-heading"  id="barra-formulario-e-tabela">
                                   Forma de pagamento diário
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body" id="grafico-vendas">
                                     <canvas id="salesChart" class="grafico-vendas"></canvas>
                                        <canvas id="distributionChart"></canvas>
                                    </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                    </div>
                    <!-- /.row -->
                    <script>
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const distributionCtx = document.getElementById('distributionChart').getContext('2d');
    const distributionChart = new Chart(distributionCtx, {
      type: 'pie',
                  data: {
                    labels: ['Dinheiro', 'Cartão', 'Pix' , 'Outro'],
                    datasets: [{
                      label: 'Forma de Recebimento',
                      data: [totalDinheiro, totalCartao, totalPix, totalOutro],
                      backgroundColor: [
                        'rgba(70, 179, 113, 0.7)',
                        'rgba(106, 90, 205, 0.7)',
                        'rgba(255, 99, 71, 0.7)',
                        'rgba(100, 05, 40, 0.7)'
                      ],
                      borderColor: [
                        'rgba(70, 179, 113, 1)',
                        'rgba(106, 90, 205, 1)',
                        'rgba(255, 99, 71, 1)',
                        'rgba(100, 05, 40, 0.7)'
                      ]
        }]
      }
    });
  </script>
<?php
include_once __DIR__. '/../Templet/footer.php';
?>