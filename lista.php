<?php

session_start();

if(!isset($_SESSION["id_usuario"])){
    header("Location: login.php");
    exit;
}

include "conexao.php";

$id_usuario = (int) $_SESSION["id_usuario"];

$id_lista = 0;
if(isset($_GET["id"])){
    $id_lista = (int) $_GET["id"];
}

$res = mysqli_query($conexao, "SELECT * FROM lista WHERE id_lista=$id_lista AND fk_id_usuario=$id_usuario");
$lista = mysqli_fetch_assoc($res);

if(!$lista){
    header("Location: perfil.php");
    exit;
}

$msg = "";

if($_POST){

    $acao = $_POST["acao"];

    if($acao == "renomear"){
        $nome = trim($_POST["nome"]);

        if($nome == ""){
            $msg = "O nome da lista não pode ficar vazio.";
        } else {
            $nome_sql = mysqli_real_escape_string($conexao, $nome);
            mysqli_query($conexao, "UPDATE lista SET nome='$nome_sql' WHERE id_lista=$id_lista AND fk_id_usuario=$id_usuario");
            $lista["nome"] = $nome;
            $msg = "Nome da lista atualizado!";
        }
    }

    if($acao == "remover"){
        $id_oportunidade = (int) $_POST["id_oportunidade"];
        mysqli_query($conexao, "DELETE FROM guarda WHERE fk_id_lista=$id_lista AND fk_id_oportunidade=$id_oportunidade");
        $msg = "Oportunidade removida da lista.";
    }

    if($acao == "deletar_lista"){
        mysqli_query($conexao, "DELETE FROM guarda WHERE fk_id_lista=$id_lista");
        mysqli_query($conexao, "DELETE FROM lista WHERE id_lista=$id_lista AND fk_id_usuario=$id_usuario");
        header("Location: perfil.php");
        exit;
    }
}

$sql = "SELECT o.* FROM guarda g JOIN oportunidade o ON o.id_oportunidade = g.fk_id_oportunidade WHERE g.fk_id_lista = $id_lista AND o.status = 'aprovada' ORDER BY o.prazo_inscricao ASC";
$resultado = mysqli_query($conexao, $sql);
$total = mysqli_num_rows($resultado);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A cientistA - <?php echo htmlspecialchars($lista["nome"]); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/oportunidades.css">
    <link rel="stylesheet" href="css/listas.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="banner">
    <h1><?php echo htmlspecialchars($lista["nome"]); ?></h1>
</div>

<main>

    <a href="perfil.php" class="voltar"><i class="bi bi-chevron-left"></i> Voltar ao perfil</a>

    <?php
    if($msg != ""){
        echo "<p class='mensagem-lista'>" . $msg . "</p>";
    }
    ?>

    <div class="lista-acoes">

        <form action="" method="post" class="form-renomear">
            <input type="hidden" name="acao" value="renomear">
            <input type="text" name="nome" value="<?php echo htmlspecialchars($lista["nome"]); ?>" maxlength="100" required>
            <button type="submit" class="botao-lista">Renomear</button>
        </form>

        <form action="" method="post" onsubmit="return confirm('Deletar esta lista? As oportunidades continuam no site, só saem da lista.');">
            <input type="hidden" name="acao" value="deletar_lista">
            <button type="submit" class="botao-lista botao-lista-perigo">Deletar lista</button>
        </form>

    </div>

    <div class="grade">
        <?php
        while($dados = mysqli_fetch_assoc($resultado)){

            $descricao = mb_strimwidth($dados["descricao"], 0, 90, "...");
            $prazo_formatado = date("d/m/Y", strtotime($dados["prazo_inscricao"]));

            echo "<div class='item-lista'>";
            echo "<a href='detalhes.php?id=" . $dados["id_oportunidade"] . "' class='cartao'>";

            if($dados["foto"] != ""){
                echo "<img src='oportunidades/uploads/" . $dados["foto"] . "' alt='Foto da oportunidade'>";
            } else {
                echo "<div class='sem-foto'></div>";
            }

            echo "<div class='cartao-texto'>";
            echo "<h3>" . htmlspecialchars($dados["nome"]) . "</h3>";
            echo "<p><b>DESCRIÇÃO:</b> " . htmlspecialchars($descricao) . "</p>";
            echo "<p><b>PRAZO DE INSCRIÇÃO:</b> <span>" . $prazo_formatado . "</span></p>";
            echo "<p><b>LOCALIZAÇÃO:</b> " . htmlspecialchars($dados["local"]) . "</p>";
            echo "</div>";
            
            echo "</a>";

            echo "<form action='' method='post'>";
            echo "<input type='hidden' name='acao' value='remover'>";
            echo "<input type='hidden' name='id_oportunidade' value='" . $dados["id_oportunidade"] . "'>";
            echo "<button type='submit' class='remover'><i class='bi bi-x-lg'></i> Remover da lista</button>";
            echo "</form>";

            echo "</div>";
        }

        if($total == 0){
            echo "<p class='vazio'>Nenhuma oportunidade salva nesta lista ainda.</p>";
        }
        ?>

    </div>

</main>
    
    <?php include "footer.php"; ?>

</body>
</html>