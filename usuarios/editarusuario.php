<?php

session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

$id = $_GET["id"];
$msg = "";

if($_POST){
    $novonome = $_POST['nome'];
    $novoemail = $_POST['email'];
    $novasenha = $_POST['senha'];

    $novotipo_usuario = 0;
    if(isset($_POST['administrador'])){
        $novotipo_usuario = 1;
    }

    if($novasenha == ""){
        $sql = "UPDATE usuario SET 
        nome='$novonome',
        email='$novoemail',
        tipo_usuario='$novotipo_usuario'
        WHERE id_usuario=$id";
    } else {
        $senhahash = password_hash($novasenha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuario SET 
        nome = '$novonome',
        email =' $novoemail',
        senha = '$senhahash',
        tipo_usuario = '$novotipo_usuario'
        WHERE id_usuario = $id";
    }

    mysqli_query($conexao, $sql);

    if(mysqli_error($conexao)){
        $msg = "Erro: " . mysqli_error($conexao);
    } else {
        $msg = "Usuária editada com sucesso!";
    }
}

$sql = "SELECT * FROM usuario WHERE id_usuario=$id";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);

$marcado_administrador = "";
if($dados["tipo_usuario"] == 1){
    $marcado_administrador = "checked";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>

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
                <a href="../administrador.php"> Administrador </a> / <a href="usuario.php"> Usuários </a> / <strong> ID<?php echo $id; ?> </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="../logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>
    
    <h1 class="lista-titulo">Editar usuário</h1>

    <?php
    if($msg != ""){
        echo "<div class='adm-mensagem'>" . $msg . "</div>";
    }
    ?>

    <form class="form-editar" action="" method="post">
        <div class="form-colunas">
            <div>
                <label>Nome:</label>
                <input type="text" name="nome" value="<?php echo $dados["nome"]; ?>" required>
        
                <label>E-mail:</label>
                <input type="text" name="email" value="<?php echo $dados["email"]; ?>" required>
            </div>

            <div>
                <label>ID:</label>
                <input type="text" value="<?php echo $dados["id_usuario"]; ?>" disabled>

                <label>Senha:</label>
                <input type="password" name="senha" placeholder="Deixe em branco para manter a atual"/>

                <label class="opcao">
                    <input type="checkbox" name="administrador" value="1" <?php echo $marcado_administrador; ?>>
                    Administrador
                </label>
            </div>

        </div>

        <div class="form-botoes">
            <button type="submit" class="btn btn-rosa">Salvar</button>
            <a href="usuario.php" class="btn btn-neutro">Voltar</a>
        </div>

    </form>

</div>
</div>

<?php include "../footer.php"; ?>

</body>
</html>