<?php 
//iniciar sessão
session_start();

//importar arquivo de conexão com o banco de dados
include('../config/config.php');

$cpf = $_POST['cpf'];
$nome = $_POST['nome'];
$sexo = $_POST['sexo'];
// nome em branco - tipoMensagem
if ($nome == ""){
    header("Location: ../tipoMensagem.php?mensagem=Nome-branco&pagina=cadastrarCliente&tipo=danger");
    exit;
}
if ($sexo == ""){
    header("Location: ../tipoMensagem.php?mensagem=Sexo-branco&pagina=cadastrarCliente&tipo=danger");
    exit;
}

$sql = "SELECT * FROM clientes WHERE nome = :nome AND cpf != :cpf";
$consulta =  $PDO->prepare($sql);
$consulta->bindParam(':nome', $nome);
$result = $consulta->execute();

// número de linhas da consulta
$numero_linhas = $consulta->rowCount();

// sql com os nomes identicos do banco de dados
$sql = "UPDATE clientes SET nome = :nome, sexo = :sexo WHERE cpf = :cpf";
$stmt = $PDO->prepare($sql);
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':sexo', $sexo);
$stmt->bindParam(':cpf', $cpf);
$result = $stmt->execute();

// checa se foi realizada a operação com o banco de dados
if (!$result){
    header("Location: ../tipoMensagem.php?mensagem=erro-sql&pagina=cadastrarCliente&tipo=danger");
    exit;
} else {
    header("Location: ../tipoMensagem.php?mensagem=ok-editarCliente&pagina=cadastrarCliente&tipo=success");
    exit;
}