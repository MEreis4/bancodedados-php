<?php 
//iniciar sessão
session_start();

//importar arquivo de conexão com o banco de dados
include('config/config.php');

//definição da timezone
date_default_timezone_set('America/Sao_Paulo');

//recebe o cpf
$cpf = $_GET['id'];
//query de consulta
$sql = "SELECT * FROM clientes WHERE cpf = :cpf";
$consulta =  $PDO->prepare($sql);
$consulta->bindParam(':cpf', $cpf);
$result = $consulta->execute();
$rows = $consulta->fetch(PDO::FETCH_ASSOC);

$nome = $rows['nome'];
$sexo = $rows['sexo'];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <?php include('include/header.php'); ?>
    <title>Document</title>
</head>
<body>
    <div class="container-fluid">
        <?php include('include/navbar.php'); ?>
        <!-- row do formulário editarCliente -->
         <div class="row formulario-login">
            <div class="col-md-offset-2 col-md-8">
                <div class="panel panel-primary">
                    <div class="panel-heading">Editar Cliente</div>
                    <div class="panel-body">
                        <!-- formulário -->
                         <form action="include/alterarCliente.php" method="post">
                            <div class="form-group">
                                <label>Nome cliente</label>
                                <input type="nome" class="form-control" id="nome" name="nome" placeholder="Nome" value="<?= $nome ?>">
                            </div>
                            <div class="form-group">
                                <label>Sexo do cliente</label>
                                <input type="sexo" class="form-control" id="sexo" name="sexo" placeholder="Sexo" value="<?= $sexo ?>">
                            </div>

                            <input type="hidden" name="cpf" id="cpf" value="<?= $cpf ?>">
                            <button type="submit" class="btn btn-success">Alterar</button>                         </form>
                    </div>
                </div>
            </div>
         </div>
         <!-- row do formulario de login -->
          <?php include('include/footer.php');?>
        </div>
        <!-- Script JS -->
        <?php include('include/scripts.php');?>
</body>
</html>