<?php
include_once __DIR__. '/../Models/class_vendas.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>App - Farmácia</title>
        <link href="../Components/style-cupom.css" rel="stylesheet" type="text/css">
    </head>

 <?php
 $id_venda = $_GET['id_venda'];
$venda = new Venda();
$dado = $venda->buscaVendaCliente($id_venda);
    if(isset($dado['cliente'])){
   ?>
<table class="printer-ticket" id="nota-geral">
 	<thead>
		<tr>
			<th class="title" colspan="3">App Farmácia</th>
		</tr>
		<tr>
			<th colspan="3" > 
				<?php
       date_default_timezone_set('America/Sao_Paulo');
       $data = date('d-m-Y H:i:s');
       echo $data;
       ?></th>
		</tr>
		<tr>
			<th colspan="3">
			<?php
				echo 'Cliente<br>';
				echo $dado['nome_cliente'].'<br>';
				$cpf = $dado['cpf_cliente'];
         $um     = substr($cpf, 0, 3);
         $dois   = substr($cpf, 3, 3);
         $tres   = substr($cpf, 6, 3);
         $quatro = substr($cpf, 9, 2);

         $listar_cpf = "$um.$dois.$tres-$quatro";
				echo "xxx.xxx.xxx-".$quatro;
			?>	
			</th>
		</tr>
		<tr>
			<th class="ttu" colspan="3">
				<b>Nota de Compra</b><br>
				<b>Nº <?= $dado['id_venda'];?></b><br>
			</th>
		</tr>
	</thead>
	<tbody>
 <?php
$venda = new Venda();
$busca = $venda->buscaVendaProdutos($id_venda);
foreach($busca as $dados):
   ?>
		<tr class="top">
			<td colspan="3"><?= $dados['nome_produto'];?></td>
		</tr>
		<tr>
			<td>R$ <?= number_format($dados['preco_venda'], 2, ',', '.');?></td>
			<td><?= $dados['quantia'];?></td>
			<td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
		</tr>
		 <?php endforeach; ?>
	</tbody>
	<tfoot>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Totais</b>
			</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Sub-total</td>
			<td align="right">R$ <?= number_format($dado['valor'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Taxa de serviço</td>
			<td align="right">R$ 0,00</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Desconto</td>
			<td align="right">R$ <?= number_format($dado['desconto'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2"><b>Total a Pagar</b></td>
			<?php $valor_liquido = $dado['valor'] - $dado['desconto'];?>
			<td align="right"><b>R$ <?= number_format($valor_liquido, 2, ',', '.');?></b></td>
		</tr>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Pagamentos</b>
			</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Pagt</td>
			<td align="right"><?= $dado['pagamento'];?></td>
		</tr>
		<tr class="sup">
			<td colspan="3" align="center">
					<button id="btn-nota"  onclick=javascript:window.print()>Imprimir</button>
			</td>
		</tr>
	</tfoot>
</table>
<?php }else{
	$venda = new Venda();
	$dado = $venda->buscaVenda($id_venda);
   ?>
<table class="printer-ticket" id="nota-geral">
 	<thead>
		<tr>
			<th class="title" colspan="3">App Farmácia</th>
		</tr>
		<tr>
			<th colspan="3" > 
				<?php
       date_default_timezone_set('America/Sao_Paulo');
       $data = date('d-m-Y H:i:s');
       echo $data;
       ?></th>
		</tr>
		<tr>
			<th colspan="3">
			Cliente<br>
			xxx.xxx.xxx-xx
			</th>
		</tr>
		<tr>
			<th class="ttu" colspan="3">
				<b>Nota de Compra</b><br>
				<b>Nº <?= $dado['id_venda'];?></b><br>
			</th>
		</tr>
	</thead>
	<tbody>
 <?php
$venda = new Venda();
$busca = $venda->buscaVendaProdutos($id_venda);
foreach($busca as $dados):
   ?>
		<tr class="top">
			<td colspan="3"><?= $dados['nome_produto'];?></td>
		</tr>
		<tr>
			<td>R$ <?= number_format($dados['preco_venda'], 2, ',', '.');?></td>
			<td><?= $dados['quantia'];?></td>
			<td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
		</tr>
		 <?php endforeach; ?>
	</tbody>
	<tfoot>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Totais</b>
			</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Sub-total</td>
			<td align="right">R$ <?= number_format($dado['valor'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Taxa de serviço</td>
			<td align="right">R$ 0,00</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Desconto</td>
			<td align="right">R$ <?= number_format($dado['desconto'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2"><b>Total a Pagar</b></td>
			<?php $valor_liquido = $dado['valor'] - $dado['desconto'];?>
			<td align="right"><b>R$ <?= number_format($valor_liquido, 2, ',', '.');?></b></td>
		</tr>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Pagamentos</b>
			</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Pagt</td>
			<td align="right"><?= $dado['pagamento'];?></td>
		</tr>
		<tr class="sup">
			<td colspan="3" align="center">
				<button id="btn-nota"  onclick=javascript:window.print()>Imprimir</button>
			</td>
		</tr>
	</tfoot>
</table>
<?php } ?>