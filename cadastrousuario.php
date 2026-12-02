<?php

session_start();

include "conexao.php";  // Inclui o código de conexão com o banco de dados

$msg = ''; // Inicia a  váriavel msg vazia

if($_POST){ // Se recebeu algo via post

    $nome = $_POST['nome']; // Cria a variável nome
    $email = $_POST['email']; // Cria a váriavel email
    $senha = $_POST['senha']; // Cria a váriavel senha
    $confirmarsenha = $_POST['confirmarsenha']; // Cria a variável da confirmação de senha


    if($senha == $confirmarsenha){
   
    $senha = password_hash($senha, PASSWORD_DEFAULT); // Gera o hash da senha que será armazenado

    $sql = "INSERT INTO usuario (nome, email, senha, tipo_usuario) VALUES ('$nome', '$email', '$senha',0)"; // Insere na tabela  usuario nome, email, senha do usuário novo e o 0 de usuário comum
    mysqli_query($conexao, $sql);

    if(mysqli_affected_rows($conexao)>0){ // Verifica se o último comando funcionou
        $msg = "<h3> Cadastro efetuado com sucesso. </h3>";
    } else {
        $msg = "<h3> Falha ao cadastrar. </h3>";
    }
    header("Location: login.php");

} else {
    $msg = "<h3> As senhas não coincidem. Tente novamente. </h3>";
}
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A cientistA - Cadastro</title>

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

    <h1> Cadastro de Usuários </h1>

    <?php
    if($msg != ''){
    echo '<p class="mensagem">' . $msg . '</p>';
    }
    ?>

    <form action="" method="POST">

    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" placeholder="Insira seu nome" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Insira seu email" required>

    <label for="senha">Senha:</label>
    <input type="password" id="senha" name="senha" placeholder="Insira sua senha" required>

    <label for="confirmarsenha">Confirmar senha:</label>
    <input type="password" id="confirmarsenha" name="confirmarsenha" placeholder="Insira sua senha novamente" required>


    <button type="submit" class="botao-principal">Cadastrar</button>

    </form>

    <p class="link-cadastro">
    Já possui conta? <a href="login.php"> Clique aqui para fazer login </a>
    </p>

</div>
</main>

<?php include "footer.php"; ?>

</body>
</html>