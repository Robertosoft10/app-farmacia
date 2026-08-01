<?php
$server = "localhost";
$user = "root";
$pass = "";
$banco = "db_sys_farmacia";
try { 
 $conexao = new PDO("mysql:host=$server;dbname=$banco", $user, $pass);
} catch (PDOException $erro){
 echo "Erro na conexão ". $erro->getMessage();
}
?>