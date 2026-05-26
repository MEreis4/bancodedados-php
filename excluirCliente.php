<?php 
//inicia a sessão
session_start();

// importa o arquivo de conexao com o banco de dados
include('config/config.php');

$cpf = $_GET['id'];

$sql = "DELETE FROM clientes WHERE cpf = :cpf";
$stmt = $PDO->prepare($sql);
$stmt->bindParam(':cpf', $cpf);
$result = $stmt->execute();

//checa se foi realizada a operação com o banco de dados
if(!$result){
    header("Location: tipoMensagem.php?mensagem=erro-sql&pagina=visualizarCliente&tipo=danger");
    exit;
}else{
    header("Location: tipoMensagem.php?mensagem=ok-deletarCliente&pagina=visualizarCliente&tipo=success");
    exit;
}
?>