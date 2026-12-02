<?php

session_start();

include "conexao.php";

$id = (int) $_GET["id"];

$sql = "SELECT o.*, c.nome AS categoria FROM oportunidade o JOIN categoria c ON c.id_categoria = o.fk_id_categoria WHERE o.id_oportunidade = $id AND o.status = 'aprovada'";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);

if(!$dados){
    header("Location: index.php");
    exit;
}

$minhas_listas = "";
if(isset($_SESSION["id_usuario"])){
    $id_usuario = (int) $_SESSION["id_usuario"];
    $minhas_listas = mysqli_query($conexao, "SELECT * FROM lista WHERE fk_id_usuario=$id_usuario ORDER BY nome");
}

$aviso = "";
if(isset($_GET["lista"])){
    if($_GET["lista"] == "ok"){
        $aviso = "Oportunidade salva na lista!";
    }
    if($_GET["lista"] == "repetida"){
        $aviso = "Essa oportunidade já está nessa lista.";
    }
    if($_GET["lista"] == "vazio"){
        $aviso = "Escolha uma lista ou digite o nome de uma nova.";
    }
    if($_GET["lista"] == "erro"){
        $aviso = "Não foi possível salvar. Tente novamente.";
    }
}

$prazo = date("d/m/Y", strtotime($dados["prazo_inscricao"]));
$inicio = date("d/m/Y", strtotime($dados["data_inicio"]));
$termino = date("d/m/Y", strtotime($dados["data_termino"]));

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $dados["nome"]; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/detalhes.css">
</head>
<body>

<?php include "header.php"; ?>

<main class="detalhes">

<div>
    <div class="caixa">
        <img src="oportunidades/uploads/<?php echo $dados["foto"]; ?>">
        <h1><?php echo $dados["nome"]; ?></h1>
    </div>

    <div class="caixa sobre">
        <h2>Sobre</h2>

        <div class="sobre-corpo">
            <p><b>PRAZO DE INSCRIÇÃO:</b> <span><?php echo $prazo; ?></span></p>
            <p><b>DATA DE INÍCIO:</b> <span><?php echo $inicio; ?></span></p>
            <p><b>DATA DE TÉRMINO:</b> <span><?php echo $termino; ?></span></p>

            <a href="<?php echo $dados["link"]; ?>" target="_blank" class="site">
                <i class="bi bi-link-45deg"></i>
                <span>ACESSE AQUI O SITE DA OPORTUNIDADE!</span>
            </a>
        </div>
    </div>

    <div class="caixa sobre">
        <h2>Salvar em uma lista</h2>

        <div class="sobre-corpo">
            <?php
            if(isset($_SESSION["id_usuario"])){
                if($aviso != ""){
                    echo "<div class='aviso-lista'>" . $aviso . "</div>";
                }

            ?>

            <form action="salvarlista.php" method="post" class="form-salvar">
                <input type="hidden" name="id_oportunidade" value="<?php echo $id; ?>">

                <label for="id_lista">Escolha uma lista:</label>
                <select name="id_lista" id="id_lista">
                    <option value="">Nenhuma selecionada</option>
                    <?php
                    while($l = mysqli_fetch_assoc($minhas_listas)){
                        echo "<option value='" . $l["id_lista"] . "'>" . htmlspecialchars($l["nome"]) . "</option>";
                    }
                    ?>
                </select>

                <label for="nova_lista">Ou crie uma nova lista:</label>
                <input type="text" name="nova_lista" id="nova_lista" maxlength="100" placeholder="Nome da nova lista">

                <button type="submit" class="botao-salvar"><i class="bi bi-bookmark-plus"></i> Salvar</button>
            </form>

            <?php
            } else {
                echo "<a href='login.php' class='site'><i class='bi bi-bookmark-plus'></i><span>ENTRE NA SUA CONTA PARA SALVAR</span></a>";
            }
            ?>
        </div>
    </div>

</div>

<div class="caixa descricao">
    <h3>Descrição:</h3>
    <p class="texto"><?php echo $dados["descricao"]; ?></p>

    <h3>Categorias:</h3>
    <div class="categorias">
        <span><?php echo $dados["categoria"]; ?></span>
    </div>

    <h3>Localização:</h3>
    <div class="local">
        <i class="bi bi-geo-alt-fill"></i>
        <div>
            <?php
            echo $dados["pais"] . "<br>";
            if($dados["estado"] != ""){
                echo $dados["estado"] . "<br>";
            }
            echo $dados["local"];
            ?>
        </div>
    </div>

</div>

</main>
    
<?php include "footer.php"; ?>

</body>
</html>