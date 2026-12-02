<?php
session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: index.php");
    exit;
}

include "conexao.php";

$id = 0;
if(isset($_GET["id"])){
    $id = (int) $_GET["id"];
}

if($_POST){
    $acao = $_POST["acao"];
    $id_admin = (int) $_SESSION["id_usuario"];

    if($acao == "aprovar"){
        $sql = "UPDATE oportunidade SET status='aprovada', fk_id_usuario_aprovou=$id_admin WHERE id_oportunidade=$id";
        mysqli_query($conexao, $sql);
    }

    if($acao == "recusar"){
        $sql = "UPDATE oportunidade SET status='rejeitada', fk_id_usuario_aprovou=$id_admin WHERE id_oportunidade=$id";
        mysqli_query($conexao, $sql);
    }

    header("Location: analise.php");
    exit;
}

$sql = "SELECT o.*, c.nome AS categoria FROM oportunidade o LEFT JOIN categoria c ON c.id_categoria = o.fk_id_categoria WHERE o.id_oportunidade = $id";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);

if(!$dados){
    header("Location: analise.php");
    exit;
}

$prazo_inscricao = date("d/m/Y", strtotime($dados["prazo_inscricao"]));

$data_inicio = "-";
if($dados["data_inicio"] != ""){
    $data_inicio = date("d/m/Y", strtotime($dados["data_inicio"]));
}

$data_termino = "-";
if($dados["data_termino"] != ""){
    $data_termino = date("d/m/Y", strtotime($dados["data_termino"]));
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/usuarios.css">
    <link rel="stylesheet" href="css/detalheanalise.css">
</head>
<body>

<div class="adm-layout">

    <aside class="adm-sidebar">
        <a href="index.php" class="adm-logo">&lt;? A cientistA</a>
        <nav>
            <a href="administrador.php"><i class="bi bi-house"></i> Geral</a>
            <a href="analise.php" class="ativo"><i class="bi bi-clipboard-check"></i> Análise</a>
            <a href="usuarios/usuario.php"><i class="bi bi-people"></i> Usuários</a>
            <a href="oportunidades/oportunidade.php"><i class="bi bi-lightbulb"></i> Oportunidades</a>
            <a href="categorias/categorias.php"><i class="bi bi-grid"></i> Categorias</a>
        </nav>
    </aside>

    <div class="adm-conteudo">

        <div class="adm-topo">
            <div class="adm-breadcrumb">
                <a href="administrador.php"> Administrador </a> / <a href="analise.php"> Análise </a> / <strong> ID<?php echo $id; ?> </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

        <h1 class="lista-titulo">Análise de oportunidade</h1>

        <div class="adm-detalhe">
            
            <div class="detalhe-coluna">

                <div class="cartao-foto">
                    <?php
                    if($dados["foto"] != ""){
                        echo "<img src='oportunidades/uploads/" . $dados["foto"] . "' alt='Foto da oportunidade'>";
                    } else {
                        echo "<div class='foto'></div>";
                    }
                    ?>
                    <h2><?php echo htmlspecialchars($dados["nome"]); ?></h2>
                </div>

                <div class="cartao-sobre">
                    <h2>Sobre</h2>

                    <div class="sobre-linhas">
                        <div class="sobre-linha">
                            <strong>Prazo de inscrição:</strong>
                            <span><?php echo $prazo_inscricao; ?></span>
                        </div>
                        <div class="sobre-linha">
                            <strong>Data de início:</strong>
                            <span><?php echo $data_inicio; ?></span>
                        </div>
                        <div class="sobre-linha">
                            <strong>Data de término:</strong>
                            <span><?php echo $data_termino; ?></span>
                        </div>

                        <?php
                        if($dados["link"] != ""){
                            echo "<div class='sobre-link'>";
                            echo "<i class='bi bi-link-45deg'></i>";
                            echo "<a href='" . htmlspecialchars($dados["link"]) . "' target='_blank'>Acesse aqui o site da oportunidade!</a>";
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>

            </div>
            <div class="cartao-descricao">

                <h3>Descrição:</h3>
                <p><?php echo htmlspecialchars($dados["descricao"]); ?></p>

                <h3>Categorias:</h3>
                <div class="categorias">
                    <span class="categoria"><?php echo $dados["categoria"]; ?></span>
                    <?php
                    if($dados["exclusivo"] == 1){
                        echo "<span class='categoria'>Exclusivo para mulheres</span>";
                    }
                    ?>
                </div>

            <h3>Localização</h3>
            <div class="localizacao">
                <i class="bi bi-geo-alt-fill"></i>
                <div>
                    <?php
                    echo $dados["pais"] . "<br>";
                    if($dados["estado"] != ""){
                        echo $dados["estado"] . "<br>";
                    }
                    echo htmlspecialchars($dados["local"]);
                    ?>
                </div>
            </div>

    <?php
    if($dados["status"] == "analise"){
        ?>
        <form action="" method="post" class="botoes-decisao">
            <button type="submit" name="acao" value="aprovar" class="btn btn-rosa">Aprovar</button>
            <button type="submit" name="acao" value="recusar" class="btn btn-recusar">Recusar</button>
        </form>
        <?php
    } else {
        $texto_status = "aprovada";
        if($dados["status"] == "rejeitada"){
            $texto_status = "rejeitada";
        }
        echo "<p class='mensagem-decidida'>Esta oportunidade já foi " . $texto_status . ".</p>";
    }
    ?>

</div>
</div>
</div>
</div>

<?php include "footer.php"; ?>
    
</body>
</html>