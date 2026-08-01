<?php
include_once __DIR__. '/../App/class_conexao.php';

class Venda{
    private $conexao;
    private $venda_tb = "tb_vendas";
    private $cliente_tb = "tb_clientes";
    private $pedido_tb = "tb_pedidos_venda";
    private $produto_tb = "tb_produtos";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConnetion();
    }


    public function listaVendas(){
        $sql = "SELECT * FROM $this->venda_tb";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscaVendaCliente($id_venda){
        $sql = "SELECT * FROM $this->venda_tb V INNER JOIN $this->cliente_tb C ON V.cliente = C.id_cliente WHERE id_venda = :id_venda";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_venda", $id_venda);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }
     public function buscaVenda($id_venda){
       $sql = "SELECT * FROM $this->venda_tb  WHERE id_venda = :id_venda";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_venda", $id_venda);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }
    public function buscaVendaProdutos($id_venda){
        $sql = "SELECT * FROM $this->pedido_tb PV INNER JOIN $this->venda_tb V ON PV.num_venda = V.id_venda INNER JOIN $this->produto_tb P ON PV.produto = P.id_produto WHERE id_venda = :id_venda";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_venda", $id_venda);
        $busca->execute();
       return $busca->fetchAll(PDO::FETCH_ASSOC);
    }

        public function deletaVenda($id_venda){
            $sql = "DELETE FROM $this->venda_tb  WHERE id_venda = :id_venda";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_venda", $id_venda);
            return $delete->execute();

        }
        
}
?>