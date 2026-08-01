<?php
session_start();
function backupMySQL_PHP($pdo, $arquivo) {
    $tabelas = [];
    $stmt = $pdo->query("SHOW TABLES");

    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        $tabelas[] = $row[0];
    }

    $sqlBackup = "";

    foreach ($tabelas as $tabela) {
        // criação da tabela
        $result = $pdo->query("SHOW CREATE TABLE $tabela")->fetch(PDO::FETCH_ASSOC);
        $sqlBackup .= "\n\n" . $result["Create Table"] . ";\n\n";

        // dados
        $dados = $pdo->query("SELECT * FROM $tabela");

        while ($linha = $dados->fetch(PDO::FETCH_ASSOC)) {
            $valores = array_map(function ($valor) use ($pdo) {
                return $pdo->quote($valor);
            }, $linha);

            $sqlBackup .= "INSERT INTO $tabela VALUES(" . implode(",", $valores) . ");\n";
        }

        $sqlBackup .= "\n\n";
    }

    file_put_contents($arquivo, $sqlBackup);
}
$pdo = new PDO("mysql:host=localhost;dbname=db_sys_farmacia;charset=utf8", "root", "");
$arquivo = "backup_" . date("Y_m_d_H_i_s") . ".sql";

backupMySQL_PHP($pdo, $arquivo);
$_SESSION['backup'] = "Backup realizado com sucesso!";
header('location: ../View/painel-home.php');
?>