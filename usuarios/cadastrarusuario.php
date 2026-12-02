<?php

session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

$msg = '';

if($_POST){

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $tipo_usuario = 0;
    if(isset($_POST['administrador'])){
    $tipo_usuario = 1;
    }

    $senha = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuario (nome, email, senha, tipo_usuario) VALUES ('$nome', '$email', '$senha', '$tipo_usuario')";
    mysqli_query($conexao, $sql);

    if(mysqli_affected_rows($conexao) > 0){ 
        $msg = "Cadastro efetuado com sucesso.";
    } else {
        $msg = "Falha ao cadastrar. Erro: " . mysqli_error($conexao);
    }
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar de Usuário</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/usuarios.css">
</head>
<body>

<div class="adm-layout">

    <aside class="adm-sidebar">
        <a href="../index.php" class="adm-logo">&lt;? A cientistA</a>
        <nav>
            <a href="../administrador.php"><i class="bi bi-house"></i> Geral</a>
            <a href="../analise.php"><i class="bi bi-clipboard-check"></i> Análise</a>
            <a href="../usuarios/usuario.php" class="ativo"><i class="bi bi-people"></i> Usuários</a>
            <a href="../oportunidades/oportunidade.php"><i class="bi bi-lightbulb"></i> Oportunidades</a>
            <a href="../categorias/categorias.php"><i class="bi bi-grid"></i> Categorias</a>
        </nav>
    </aside>

    <div class="adm-conteudo">

        <div class="adm-topo">
            <div class="adm-breadcrumb">
                <a href="../administrador.php"> Administrador </a> / <a href="usuario.php"> Usuários </a> / <strong> Cadastrar usuários </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="../logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

    <h1 class="lista-titulo">Cadastrar usuário</h1>

    <?php
    if($msg != ""){
        echo "<div class='adm-mensagem'>" . $msg . "</div>";
    }
    ?>

    <form class="form-editar" action="" method="POST">

    <div class="form-colunas">

        <div>
            <label>Nome:</label>
            <input type="text" name="nome" placeholder="Insira o nome" required/>

            <label>E-mail:</label>
            <input type="text" name="email" placeholder="Insira o e-mail" required>
        </div>

        <div>
            <label>Senha:</label>
            <div class="campo-senha">
                <input type="password" id="senha" name="senha" placeholder="Insira a senha" required/>
                <i class="bi bi-eye" id="olho"></i>
            </div>

            <label class="opcao">
                <input type="checkbox" name="administrador" value="1">
                Administrador
            </label>
        </div>

    </div>

    <div class="form-botoes">
        <button type="submit" class="btn btn-rosa">Cadastrar</button>
        <a href="usuario.php" class="btn btn-neutro">Voltar</a>
    </div>

    </form>

    </div>
</div>

<?php include "../footer.php"; ?>


<script>
    const senhaInput = document.getElementById("senha");
    const eyeIcon = document.querySelector(".bi-eye");
    
    eyeIcon.addEventListener("click", function() {
        if (senhaInput.type === "password") {
            senhaInput.type = "text";
            eyeIcon.classList.remove("bi-eye");
            eyeIcon.classList.add("bi-eye-slash");
        } else {
            senhaInput.type = "password";
            eyeIcon.classList.remove("bi-eye-slash");
            eyeIcon.classList.add("bi-eye");
        }
    });
</script>

</body>
</html>