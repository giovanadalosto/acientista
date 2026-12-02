<?php

session_start();

if(!isset($_SESSION["id_usuario"])){
    header("Location: login.php");
    exit;
}

include "conexao.php";

$id = (int) $_SESSION["id_usuario"];
$msg = "";
$editando = false;

if(isset($_GET["editar"])){
    $editando = true;
}

if($_POST){

    $acao = $_POST["acao"];

    if($acao == "salvar"){
        $editando = true;

        $nome = mysqli_real_escape_string($conexao, $_POST["nome"]);
        $email = mysqli_real_escape_string($conexao, $_POST["email"]);
        $senha = $_POST["senha"];
        $confirmarsenha = $_POST["confirmarsenha"];

        $res_email = mysqli_query($conexao, "SELECT id_usuario FROM usuario WHERE email='$email' AND id_usuario != $id");

        if(mysqli_num_rows($res_email) > 0){
            $msg = "Este email já está sendo usado por outra conta.";
        } else if($senha != $confirmarsenha) {
            $msg = "As senhas não coincidem. Tente novamente.";
        } else {
            if($senha == ""){
                $sql = "UPDATE usuario SET nome='$nome', email='$email' WHERE id_usuario=$id"; 
            } else {
                $senhahash = password_hash($senha, PASSWORD_DEFAULT);
                $sql = "UPDATE usuario SET nome='$nome', email='$email', senha='$senhahash' WHERE id_usuario=$id";
            }

            mysqli_query($conexao, $sql);

            if(mysqli_error($conexao)){
                $msg = "Erro: " . mysqli_error($conexao);
            } else {
                $msg = "Perfil atualizado com sucesso!";
                $editando = false;

                $_SESSION["nome"] = $_POST["nome"];
                $_SESSION["email"] = $_POST["email"];
            }
        }
    }

    if($acao == "deletar"){

        $qtd_admins = mysqli_num_rows(mysqli_query($conexao, "SELECT id_usuario FROM usuario WHERE tipo_usuario=1"));

        if($_SESSION["tipo_usuario"] == 1 and $qtd_admins <= 1){
            $msg = "Você é a única administradora do site. Cadastre outra administradora antes de deletar sua conta.";
        } else {
            mysqli_query($conexao, "UPDATE oportunidade SET fk_id_usuario_aprovou=NULL WHERE fk_id_usuario_aprovou=$id");
        
            mysqli_query($conexao, "DELETE FROM guarda WHERE fk_id_lista IN (SELECT id_lista FROM lista WHERE fk_id_usuario=$id)");

            mysqli_query($conexao, "DELETE FROM oportunidade WHERE fk_id_usuario_cadastrou=$id");
        
            mysqli_query($conexao, "DELETE FROM lista WHERE fk_id_usuario=$id");
        
            mysqli_query($conexao, "DELETE FROM usuario WHERE id_usuario=$id");
        
            if(mysqli_affected_rows($conexao) > 0){
                session_destroy();
                header("Location: index.php");
                exit;
            } else {
                $msg = "Não foi possível deletar a conta. Erro: " . mysqli_error($conexao);
            }
        }
    }
}

$resultado = mysqli_query($conexao, "SELECT * FROM usuario WHERE id_usuario=$id");
$dados = mysqli_fetch_assoc($resultado);

if(!$dados){
    session_destroy();
    header("Location: index.php");
    exit;
}

if($editando and $_POST){
    $dados["nome"] = $_POST["nome"];
    $dados["email"] = $_POST["email"];
}

$tipo_texto = "Usuária comum";
if($dados["tipo_usuario"] == 1){
    $tipo_texto = "Administradora";
}

$sql = "SELECT l.id_lista, l.nome, COUNT(g.fk_id_oportunidade) AS qtd FROM lista l LEFT JOIN guarda g ON g.fk_id_lista = l.id_lista WHERE l.fk_id_usuario = $id GROUP BY l.id_lista, l.nome ORDER BY l.nome";
$res_listas = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A cientistA - Meu peril</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="stylesheet" href="css/listas.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

<?php include "header.php"; ?>

<main class="pagina-form">
    <div class="cartao">
        <h1>Meu perfil</h1>

        <?php
        if($msg != ""){
            echo '<p class="mensagem">' . $msg . '</p>';
        }
        ?>

        <?php
        if($editando){
        ?>
        <form action="" method="post">
            <input type="hidden" name="acao" value="salvar">

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($dados["nome"]); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($dados["email"]); ?>" required>

            <label for="senha">Nova senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Deixe em branco para manter a atual">

            <label for="confirmarsenha">Confirmar nova senha:</label>
            <input type="password" id="confirmarsenha" name="confirmarsenha" placeholder="Repita a nova senha">

            <button type="submit" class="botao-principal">Salvar</button>
        </form>

        <a class="link-esqueci" href="perfil.php">Cancelar</a>

        <?php
        } else {
        ?>

        <div class="perfil-linha">
            <strong>Nome</strong>
            <p><?php echo htmlspecialchars($dados["nome"]); ?></p>
        </div>

        <div class="perfil-linha">
            <strong>Email</strong>
            <p><?php echo htmlspecialchars($dados["email"]); ?></p>
        </div>

        <div class="perfil-linha">
            <strong>Tipo de conta</strong>
            <p><?php echo $tipo_texto; ?></p>
        </div>

        <div class="perfil-listas">
            <h2>Minhas listas</h2>

            <?php
            if(mysqli_num_rows($res_listas) == 0){
                echo "<p>Você ainda não tem listas. Abra uma oportunidade e use \"Salvar em uma lista\".</p>";
            }

            while($lista = mysqli_fetch_assoc($res_listas)){
                echo "<a href='lista.php?id=" . $lista["id_lista"] . "'>";
                echo htmlspecialchars($lista["nome"]);
                echo "<span>" . $lista["qtd"] . " oportunidade(s)</span>";
                echo "</a>";
            }
            ?>
        </div>

        <a class="botao-principal" href="perfil.php?editar=1">Editar perfil</a>

        <div class="zona-perigo">
            <p>Ao deletar sua conta, ela, suas listas e todas as oportunidades que você cadastrou serão apagadas. Essa ação não pode ser desfeita.</p>

            <form action="" method="post" onsubmit="return confirm('Tem certeza que deseja deletar sua conta? Essa ação não pode ser desfeita.');">
            <input type="hidden" name="acao" value="deletar">
            <button type="submit" class="botao-perigo">Deletar minha conta</button>
            </form>
        </div>

        <?php
        }
        ?>

    </div>
</main>

<?php include "footer.php"; ?>
    
</body>
</html>