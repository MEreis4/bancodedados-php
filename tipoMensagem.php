<?php 
//definição da timezone
date_default_timezone_set('America/Sao_Paulo');

// pegar variavel de mensagem
$mensagem = $_GET['mensagem'];
$pagina = $_GET['pagina'];
$tipo = $_GET['tipo'];

// echo $mensagem
if ($mensagem == "Nome-branco"){
    $msg = "Erro - Nome em branco!";
}else if($mensagem == "Sexo-branco"){
    $msg = "Erro - Sexo em branco!";
}else if($mensagem == "ok-editarCliente"){
    $msg = "Registro alterado com sucesso!";
}else if($mensagem == "erro-sql"){
    $msg = "Ocorreu um erro na operação com o banco de dados!";
}else if($mensagem == "ok-deletarCliente"){
    $msg = "Registro deletado com sucesso!";
} else {
    $msg = "Erro!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <?php include('include/header.php'); ?>
    <title>Document</title>
</head>
<body>
    <div class="container-fluid">
            <?php include('include/exibirMensagem.php'); ?>

            <?php include('include/footer.php'); ?>
    </div>
    <!-- Scripts JS -->
    <?php include('include/scripts.php'); ?>
</body>
</html>