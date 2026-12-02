<?php

session_start();

include "../conexao.php";

$id = $_GET["id"];

$sql = "DELETE FROM oportunidade WHERE id_oportunidade=$id";
mysqli_query($conexao,$sql);

echo "Oportunidade deletada com sucesso!";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar</title>
</head>
<body>
    <br>
    <a href="oportunidade.php"> Voltar </a>
</body>
</html>