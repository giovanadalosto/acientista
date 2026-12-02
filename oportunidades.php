<?php

session_start();

include "conexao.php";

$busca = "";
$categoria = "";
$pais = "";
$prazo = "";
$data_inicio = "";
$data_termino = "";
$exclusivo = "";
$pagina = "1";

if(isset($_GET["busca"])){
    $busca = mysqli_real_escape_string($conexao, $_GET["busca"]);
}

if(isset($_GET["categoria"])){
    $categoria = mysqli_real_escape_string($conexao, $_GET["categoria"]);
}

if(isset($_GET["pais"])){
    $pais = mysqli_real_escape_string($conexao, $_GET["pais"]);
}

if(isset($_GET["prazo"])){
    $prazo = mysqli_real_escape_string($conexao, $_GET["prazo"]);
}

if(isset($_GET["data_inicio"])){
    $data_inicio = mysqli_real_escape_string($conexao, $_GET["data_inicio"]);
}

if(isset($_GET["data_termino"])){
    $data_termino = mysqli_real_escape_string($conexao, $_GET["data_termino"]);
}

if(isset($_GET["exclusivo"])){
    $exclusivo = mysqli_real_escape_string($conexao, $_GET["exclusivo"]);
}

if(isset($_GET["pagina"])){
    $pagina = (int) $_GET["pagina"];
}

if($pagina < 1){
    $pagina = 1;
}

$where = "WHERE status = 'aprovada' AND nome LIKE '%$busca%'";

if($categoria != ""){
    $where = $where . " AND fk_id_categoria = '$categoria'";
}

if($pais != ""){
    $where = $where . " AND pais = '$pais'";
}

if($prazo != ""){
    $where = $where . " AND prazo_inscricao <= '$prazo'";
}

if($data_inicio != ""){
    $where = $where . " AND data_inicio >= '$data_inicio'";
}

if($data_termino != ""){
    $where = $where . " AND data_termino <= '$data_termino'";
}

if($exclusivo == "sim"){
    $where = $where . " AND exclusivo = 1";
}

if($exclusivo == "nao"){
    $where = $where . " AND exclusivo = 0";
}

$por_pagina = 12;

$total = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade $where"));
$total_paginas = ceil($total / $por_pagina);
$inicio = ($pagina - 1) * $por_pagina;

$resultado = mysqli_query($conexao, "SELECT * FROM oportunidade $where ORDER BY prazo_inscricao ASC LIMIT $inicio, $por_pagina");

$url = "busca=" . urlencode($busca) . "&categoria=$categoria&pais=" . urlencode($pais) . "&prazo=$prazo&data_inicio=$data_inicio&data_termino=$data_termino&exclusivo=$exclusivo";

$estilo_filtros = "";
if($categoria != "" or $pais != "" or $prazo != "" or $data_inicio != "" or $data_termino != "" or $exclusivo != ""){
    $estilo_filtros = "style='display:block'";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oportunidades</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/oportunidades.css">
</head>
<body>
    
<?php include "header.php"; ?>

<div class="banner">
    <h1>OPORTUNIDADES</h1>
</div>

<main>
    <form action="" method="get">
        <div class="barra">
            <div class="busca">
                <i class="bi bi-search"></i>
                <input type="text" name="busca" placeholder="PESQUISE POR OPORTUNIDADES..." value="<?php echo $busca; ?>">
            </div>


            <button type="button" class="botao-filtros" onclick="mostrarFiltros()">
                <i class="bi bi-funnel"></i> FILTROS
            </button>
        </div>

        <div class="filtros" id="filtros" <?php echo $estilo_filtros; ?>>

        <div>
            Categoria: <br>
            <select name="categoria">
                <option value="">Todas</option>
                <?php
                $res_categoria = mysqli_query($conexao, "SELECT * FROM categoria");
                while($c = mysqli_fetch_assoc($res_categoria)){
                    $marcado = "";
                    if($categoria == $c["id_categoria"]){
                        $marcado = "selected";
                    }
                    echo "<option value='". $c["id_categoria"] . "' $marcado>" . $c["nome"] . "</option>";
                }
                ?>
                </select>
        </div>

        <div>
            País: <br>
            <select name="pais">
                <option value="">Todos</option>
                <?php
                $res_pais = mysqli_query($conexao, "SELECT DISTINCT pais FROM oportunidade WHERE status='aprovada' ORDER BY pais");
                while($p = mysqli_fetch_assoc($res_pais)){
                    $marcado = "";
                    if($pais == $p["pais"]){
                        $marcado = "selected";
                    }
                    echo "<option value='" . $p["pais"] . "' $marcado>" . $p["pais"] . "</option>";
                }
                ?>
            </select>
        </div>

        <div>
            Prazo de inscrição até: <br>
            <input type="date" name="prazo" value="<?php echo $prazo; ?>">
        </div>

        <div>
            Data de início: <br>
            <input type="date" name="data_inicio" value="<?php echo $data_inicio; ?>">
        </div>

        <div>
            Data de término: <br>
            <input type="date" name="data_termino" value="<?php echo $data_termino; ?>">
        </div>

        <div>
            Exclusivo para mulheres: <br>
            <select name="exclusivo">
                <option value="">Todas</option>
                <option value="sim" <?php if($exclusivo == "sim"){ echo "selected"; } ?>>Exclusivo</option>
                <option value="nao" <?php if($exclusivo == "nao"){ echo "selected"; } ?>>Abertas a todos</option>
            </select>
        </div>

        <div>
            <button type="submit" class="botao-aplicar">Aplicar</button>
            <a href="oportunidades.php" class="limpar">Limpar</a>
        </div>

        </div>
    </form>

    <div class="grade">
        <?php
        while($dados = mysqli_fetch_assoc($resultado)){

        $descricao = $dados["descricao"];
        if(strlen($descricao) > 90){
            $descricao = substr($descricao, 0, 90) . "...";
        }

        $prazo_formatado = date("d/m/Y", strtotime($dados["prazo_inscricao"]));

        echo "<a href='detalhes.php?id=" . $dados["id_oportunidade"] . "' class='cartao'>";

        if($dados["foto"] != ""){
            echo "<img src='oportunidades/uploads/" . $dados["foto"] . "'>";
        } else {
            echo "<div class='sem-foto'></div>";
        }

        echo "<div class='cartao-texto'>";
        echo "<h3>" . $dados["nome"] . "</h3>";
        echo "<p><b>DESCRIÇÃO:</b> " . $descricao . "</p>";
        echo "<p><b>PRAZO DE INSCRIÇÃO:</b> <span>" . $prazo_formatado . "</span></p>";
        echo "<p><b>LOCALIZAÇÃO:</b> " . $dados["local"] . "</p>";
        echo "</div>";

        echo "</a>";
        }

        if($total == 0){
            echo "<p class='vazio'>Nenhuma oportunidade encontrada.</p>";
        }
        ?>
        </div>

        <div class="paginas">
            <?php
            if($pagina > 1){
                echo "<a href='?pagina=" . ($pagina - 1) . "&$url'><i class='bi bi-chevron-left'></i></a>";
            }

            for($i = 1; $i <= $total_paginas; $i++){
                $classe = "";
                if($i == $pagina){
                    $classe = "atual";
                }
                echo "<a class='$classe' href='?pagina=$i&$url'>$i</a>";
            }

            if($pagina < $total_paginas){
                echo "<a href='?pagina=" . ($pagina + 1) . "&$url'><i class='bi bi-chevron-right'></i></a>";
            }
            ?>
        </div>
</main>

<?php include "footer.php"; ?>

<script>
    function mostrarFiltros() {
        var caixa = document.getElementById("filtros");
        if (caixa.style.display == "block") {
            caixa.style.display = "none";
        } else {
            caixa.style.display = "block";
        }
    }
</script>

</body>
</html>