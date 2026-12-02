<?php

session_start(); // Inicia a sessão

include "conexao.php"; // Inclui a conexão com o banco de dados

$msg = '';

if($_POST){ // Se enviou dados pelo post

    $email = $_POST['email']; // Cria a variável email
    $senha = $_POST['senha']; // Cria a variável senha

    $sql = "SELECT * FROM usuario WHERE email='$email'"; // Faz a busca no banco de dados
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){
        
        $dados = mysqli_fetch_assoc($resultado);

        if(password_verify($senha, $dados["senha"])){

            $_SESSION["email"] = $dados["email"];
            $_SESSION["id_usuario"] = $dados["id_usuario"];
            $_SESSION["tipo_usuario"] = $dados["tipo_usuario"];
            $_SESSION["nome"] = $dados["nome"];

            if($dados["tipo_usuario"] == 1){
                header("Location: administrador.php");
                exit;
            }

            if($dados["tipo_usuario"] == 0){
                header("Location: index.php");
                exit;
            }
        } else {
            $msg = "Senha incorreta, tente novamente.";
        }
    } else {
        $msg = "Usuário não encontrado.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A cientistA - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

<?php include "header.php"; ?>

<main class="pagina-form">
    <div class="cartao">
    
<h1> Login </h1>

<?php
if($msg != ''){
    echo '<p class="mensagem">' . $msg . '</p>';
}
?>

<form action="" method="POST">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Insira seu email" required>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" placeholder="Insira sua senha" required>

        <button type="submit" class="botao-principal">Continuar</button>

</form>

<a class="link-esqueci" href="#">Esqueci minha senha</a>

<p class="link-cadastro">
    Não possui conta? <a href="cadastrousuario.php"> Clique aqui para se cadastrar </a>
</p>

</div>
</main>

<?php include "footer.php"; ?>

</body>
</html>