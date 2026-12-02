<?php
if (!isset($_SESSION)) {
    session_start();
}

include "conexao.php";

$sql_categorias = "SELECT * FROM categoria";
$res_categorias = mysqli_query($conexao, $sql_categorias);

$sql_deadlines = "SELECT * FROM oportunidade WHERE status='aprovada' AND prazo_inscricao >= CURDATE() ORDER BY prazo_inscricao ASC LIMIT 12";
$res_deadlines = mysqli_query($conexao, $sql_deadlines);

$sql_destaques = "SELECT * FROM oportunidade WHERE status='aprovada' ORDER BY id_oportunidade DESC LIMIT 9";
$res_destaques = mysqli_query($conexao, $sql_destaques);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A cientistA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

<!-- CABEÇALHO -->

<?php include "header.php"; ?>

<section class="topo">
    <p class="topo-texto"> A cientistA é um website para divulgar oportunidades para meninas e mulheres em STEM. </p>
    <h2 class="topo-titulo"> CHEQUE AS CATEGORIAS DISPONÍVEIS: </h2>

    <div class="area-carrossel">
        <button class="seta seta-branca" onclick="rolar('categorias', -1)"><i class="bi bi-chevron-left"></i></button>

        <div class="carrossel" id="categorias">
            <?php
            while ($categoria = mysqli_fetch_assoc($res_categorias)) {

            $icone = "bi-people";
            if ($categoria["nome"] == "Congresso" or $categoria["nome"]== "Congressos"){
                $icone = "bi-chat-square-text";
            }
            if ($categoria["nome"] == "Workshop" or $categoria["nome"]== "Workshops"){
                $icone = "bi-lightbulb";
            }
            if($categoria["nome"]  == "Mentoria" or $categoria["nome"]== "Mentorias"){
                $icone = "bi-person-workspace";
            }

            echo "<div class='cartao-categoria'>";
            echo "<i class='bi " . $icone . "'></i>";
            echo "<a href='oportunidades.php?categoria=" . $categoria["id_categoria"] . "' class='botao-degrade'>" . $categoria["nome"] . "</a>";
            echo "</div>";
            }
            ?>
            </div>

        <button class="seta seta-branca" onclick="rolar('categorias', 1)"><i class="bi bi-chevron-right"></i></button>
    </div>

    <form action="oportunidades.php" method="get" class="busca">
        <i class="bi bi-search"></i>
        <input type="text" name="busca" placeholder="PESQUISE POR OPORTUNIDADES...">
    </form>
</section>

<section class="secao">
    <h2 class="titulo-secao"><i class="bi bi-calendar-event"></i> PRÓXIMAS DEADLINES:</h2>

    <div class="area-carrossel">
        <button class="seta seta-rosa" onclick="rolar('prazos', -1)"><i class="bi bi-chevron-left"></i></button>

        <div class="carrossel grade-prazos" id="prazos">

        <?php
        while ($oportunidade = mysqli_fetch_assoc($res_deadlines)){
            $data = date("d/m/Y", strtotime($oportunidade["prazo_inscricao"]));;

            echo "<a href='detalhes.php?id=" . $oportunidade["id_oportunidade"] . "' class='cartao-prazo'>";
            echo "<div class='prazo-data'>" . $data . "</div>";
            echo "<div class='prazo-corpo'>";

            if($oportunidade["foto"] != ""){
                echo "<img src='oportunidades/uploads/" . $oportunidade["foto"] . "' alt='Foto da oportunidade'>";
            } else {
                echo "<div class='sem-foto'> Foto da oportunidade</div>";
            }

            echo "<span>" . $oportunidade["nome"] . "</span>";
            echo "</div>";
            echo "</a>";
        }
        ?>
        </div>

        <button class="seta seta-rosa" onclick="rolar('prazos', 1)"><i class="bi bi-chevron-right"></i></button>
    </div>
</section>

<section class="secao">
    <h2 class="titulo-secao"><i class="bi bi-award"></i> OPORTUNIDADES EM DESTAQUE:</h2>

    <div class="area-carrossel">
        <button class="seta seta-rosa" onclick="rolar('destaques', -1)"><i class="bi bi-chevron-left"></i></button>

        <div class="carrossel" id="destaques">
            <?php
            while ($oportunidade = mysqli_fetch_assoc($res_destaques)) {
                echo "<div class='cartao-categoria'>";

                if($oportunidade["foto"] != ""){
                    echo "<img src='oportunidades/uploads/" . $oportunidade["foto"] . "' alt='Foto da oportunidade'>";
                } else {
                    echo "<i class='bi bi-image'></i>";
                }

                echo "<a href='detalhes.php?id=" . $oportunidade["id_oportunidade"] . "' class='botao-degrade'>" . $oportunidade["nome"] . "</a>";
                echo "</div>";
            }
            ?>
        </div>

        <button class="seta seta-rosa" onclick="rolar('destaques', 1)"><i class="bi bi-chevron-right"></i></button>
    </div>

    <div class="centro">
        <a href="oportunidades.php" class="botao-rosa">Ver todas as oportunidades</a>
    </div>
</section>

<section class="chamada">
    <h2> GOSTARIA DE DIVULGAR ALGUMA OPORTUNIDADE? </h2>
    <a href="cadastrooportunidade.php" class="botao-branco">Cadastre agora sua oportunidade</a>
    <p>AJUDE E APOIE OUTRAS MULHERES CIENTISTAS AO CADASTRAR OPORTUNIDADES.</p>
</section>

<?php include "footer.php"; ?>

<script>
    function rolar(id, lado) {
        var caixa = document.getElementById(id);
        caixa.scrollLeft = caixa.scrollLeft + lado * (caixa.clientWidth + 20);
    }
    </script>

</body>
</html>