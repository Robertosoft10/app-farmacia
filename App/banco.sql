
 /*
 create database db_sys_farmacia;
	use db_sys_farmacia;
*/
	create table tb_usuarios(
		id_usuario int not null auto_increment,
		nome_usuario varchar(100),
		cpf_usuario varchar(20),
		email_usuario varchar(100),
		nivel_usuario varchar(20),
		endereco_usuario varchar(500),
		senha_usuario varchar(255),
		data_usuario varchar(255),
		primary key(id_usuario)
		);

		create table tb_produtos(
		id_produto int not null auto_increment,
		nome_produto varchar(50),
		codigo_barra varchar(50),
		preco_custo varchar(20),
		preco_venda varchar(20),
		quantidade varchar(20),
		unidade varchar(10),
		descricao varchar(500),
		data_produto varchar(100),
		primary key(id_produto)
		);
		
		create table tb_clientes(
		id_cliente int not null auto_increment,
		nome_cliente varchar(100),
		cpf_cliente varchar(50),
		endereco_cliente varchar(500),
		cidade_cliente varchar(100),
		fone_cliente varchar(20),
		data_cliente varchar(50),
		primary key(id_cliente)
		);

		create table tb_vendas(
		id_venda int not null auto_increment,
		valor varchar(100),
		pagamento varchar(50),
		desconto varchar(20),
		cliente int,
		usuario varchar(255),
		data_venda varchar(50),
		foreign key(cliente) references tb_clientes (id_cliente),
		primary key(id_venda)
		);
		
		create table tb_pedidos_venda(
		id_pedido_venda int not null auto_increment,
		produto int,
		quantia varchar(50),
		sub_total varchar(20),
		num_venda int,
		foreign key(produto) references tb_produtos (id_produto),
		foreign key(num_venda) references tb_vendas (id_venda),
		primary key(id_pedido_venda)
		);