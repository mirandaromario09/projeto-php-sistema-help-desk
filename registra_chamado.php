<?php require_once "validador_acesso.php" ?>

<?php

$titulo = $_POST["titulo"];
$categoria = $_POST["categoria"];
$descricao = $_POST["descricao"];
$email = $_SESSION["email"];
$data = date("d/m/Y H:i:s");

$texto = $email . "|" . $titulo . "|" . $categoria . "|" . $descricao . "|" . $data . PHP_EOL;

$arquivo = fopen("chamados.txt", "a");

fwrite($arquivo, $texto);

fclose($arquivo);

header("Location: abrir_chamado.php?chamado=sucesso");

?>

