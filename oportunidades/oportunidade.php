<?php

session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

function cortar($texto, $tamanho){
    return mb_strimwidth($texto, 0 , $tamanho, "...");
}

function data($data){
    return date("d/m/Y", strtotime($data));
}

// Busca, filtro e página que vem pela url de acordo com o que o usuario preencher
$busca = "";
$categoria = "";
$pais = "";
$prazo = "";
$data_inicio = "";
$data_termino = "";
$exclusivo =  "";
$pagina = "1";

if(isset($_GET["busca"])){
    $busca = $_GET["busca"];
}

if(isset($_GET["categoria"])){
    $categoria = $_GET["categoria"];
}

if(isset($_GET["pais"])){
    $pais = $_GET["pais"];
}

if(isset($_GET["prazo"])){
    $prazo = $_GET["prazo"];
}

if(isset($_GET["data_inicio"])){
    $data_inicio = $_GET["data_inicio"];
}

if(isset($_GET["data_termino"])){
    $data_termino = $_GET["data_termino"];
}

if(isset($_GET["exclusivo"])){
    $exclusivo = $_GET["exclusivo"];
}

if(isset($_GET["pagina"])){
    $pagina = $_GET["pagina"];
}

// Monta o sql que vai buscar la no phpmyadmin as coisas
$sql = "SELECT o.*, u.nome AS autor FROM oportunidade o JOIN usuario u ON u.id_usuario = o.fk_id_usuario_cadastrou WHERE o.nome LIKE '%$busca%'";

if($categoria != ""){
    $sql = $sql . " AND o.fk_id_categoria = '$categoria'";
}

if($pais != ""){
    $sql = $sql . " AND o.pais = '$pais'";
}

if($prazo != ""){
    $sql = $sql . " AND o.prazo_inscricao <= '$prazo'";
}

if($data_inicio != ""){
    $sql = $sql . " AND o.data_inicio >= '$data_inicio'";
}

if($data_termino != ""){
    $sql = $sql . " AND o.data_termino <= '$data_termino'";
}

if($exclusivo == "sim"){
    $sql = $sql . " AND o.exclusivo = 1";
}

if($exclusivo == "nao"){
    $sql = $sql . " AND o.exclusivo = 0";
}

$total = mysqli_num_rows(mysqli_query($conexao, $sql));
$total_paginas = ceil($total / 10);

$inicio = ($pagina - 1) * 10;
$resultado = mysqli_query($conexao, $sql . " LIMIT $inicio, 10");
$mostrando = mysqli_num_rows($resultado);

$url = "busca=$busca&categoria=$categoria&pais=$pais&prazo=$prazo&data_inicio=$data_inicio&data_termino=$data_termino&exclusivo=$exclusivo";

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
            <a href="../usuarios/usuario.php"><i class="bi bi-people"></i> Usuários</a>
            <a href="../oportunidades/oportunidade.php" class="ativo"><i class="bi bi-lightbulb"></i> Oportunidades</a>
            <a href="../categorias/categorias.php"><i class="bi bi-grid"></i> Categorias</a>
        </nav>
    </aside>

    <div class="adm-conteudo">

        <div class="adm-topo">
            <div class="adm-breadcrumb">
                <a href="../administrador.php"> Administrador </a> / <strong> Oportunidades </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="../logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

        <h1 class="lista-titulo">Lista de oportunidades</h1>

        <form action="" method="get">
            
        <div class="lista-ferramentas">
                <div class="busca-lista">
                    <i class="bi bi-search"></i>
                    <input type="text" name="busca" value="<?php echo $busca; ?>" placeholder="Pesquisar">
                </div>

                <button type="button" class="botao-filtros" onclick="mostrarFiltros()"><i class="bi bi-funnel"></i>Filtros</button>

                <a class="btn btn-rosa" href="cadastraroportunidade.php">Cadastrar oportunidade</a>
        </div>

        <div class="caixa-filtros" id="filtros" <?php echo $estilo_filtros; ?>>

        <div>
            Categoria: <br>
            <select name="categoria">
                <option value="">Todas</option>
                <?php
                $res_categoria = mysqli_query($conexao, "SELECT * FROM categoria");
                while($dados = mysqli_fetch_assoc($res_categoria)){
                    $marcado = "";
                    if($categoria == $dados['id_categoria']){
                        $marcado = "selected";
                    }
                    echo "<option value='" . $dados['id_categoria'] . "' $marcado>" . $dados['nome'] . "</option>";
                }
                ?>
                </select>
        </div>
        
        <div>
            País:<br>
            <select name="pais">
                <option value="">Todos</option>
                <?php
                $res_pais = mysqli_query($conexao, "SELECT DISTINCT pais FROM oportunidade ORDER BY pais");
                while($dados = mysqli_fetch_assoc($res_pais)){
                    $marcado = "";
                    if($pais == $dados['pais']){
                        $marcado = "selected";
                    }
                    echo "<option value='" . $dados['pais'] . "' $marcado>" . $dados['pais']  . "</option>";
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
                <option value="sim" <?php if($exclusivo == "sim"){ echo "selected"; }  ?>>Exclusivo</option>
                <option value="nao" <?php if($exclusivo == "nao"){ echo "selected"; }  ?>>Abertas a todos</option>
            </select>
        </div>

        <div>
            <button type="submit" class="botao-aplicar">Aplicar</button>
            <a href="oportunidade.php" class="limpar">Limpar</a>
        </div>

        </div>
        </form>

        <div class="lista-caixa">
            <div class="tabela-rolagem">
                <table class="adm-tabela listagem pequena">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Usuário</th>
                             <th>Data Cadastro</th>
                             <th>Data Início</th>
                             <th>Data Término</th>
                             <th>Prazo de Inscrição</th>
                             <th>Descrição</th>
                             <th>País</th>
                             <th>Estado</th>
                             <th>Local</th>
                             <th>Link</th>
                             <th>Exclusivo</th>
                             <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    while($dados = mysqli_fetch_assoc($resultado)){
                        echo "<tr>";
                        echo "<td>" . $dados['id_oportunidade'] . "</td>";
                        echo "<td>". cortar($dados['nome'], 25) . "</td>";
                        echo "<td>" .cortar($dados['autor'], 12) . "</td>";
                        echo "<td>" . data($dados['data_cadastro']) . "</td>";
                        echo "<td>" . data($dados['data_inicio']) . "</td>";
                        echo "<td>" . data($dados['data_termino']) . "</td>";
                        echo "<td>" . data($dados['prazo_inscricao']) . "</td>";
                        echo "<td>" . cortar($dados['descricao'], 14) . "</td>";
                        echo "<td>" . $dados['pais'] . "</td>";

                        $estado_tabela = "NULL";
                        if($dados['estado'] != ""){
                            $estado_tabela = $dados['estado'];
                        }
                        echo "<td>" . $estado_tabela . "</td>";
                        
                        echo "<td>" . cortar($dados['local'], 12) . "</td>";
                        echo "<td>" . cortar($dados['link'], 10) . "</td>";
                        if($dados['exclusivo'] == 1){
                            echo "<td> Sim </td>";
                        } else {
                            echo "<td> Não </td>";
                        }
                        echo "<td><div class='acoes'>";
                        echo "<a href='editaroportunidade.php?id=" . $dados['id_oportunidade'] . "'><i class='bi bi-pencil-square'></i></a>";
                        echo "<a class='excluir' href='deletaroportunidade.php?id=" . $dados['id_oportunidade'] . "' onclick=\"return confirm('Excluir esta oportunidade?');\"><i class='bi bi-trash'></i></a>";
                        echo "</div></td>";
                        echo "</tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>

            <div class="rodape-tabela">
                <span>Mostrando <?php echo $mostrando; ?> de <?php echo $total; ?> resultados</span>

                <div class="paginacao">
                    <?php
                    if($pagina > 1){
                        echo "<a href='?pagina=" . ($pagina - 1) . "&$url'><i class='bi bi-chevron-left'></i></a>";
                    }

                    for($i = 1; $i <= $total_paginas; $i++){
                        $classe = "pg";
                        if($i == $pagina){
                            $classe = "pg ativa";
                        }
                        echo "<a class='$classe' href='?pagina=$i&$url'>$i</a>";
                    }

                    if($pagina < $total_paginas){
                        echo "<a href='?pagina=" . ($pagina + 1) . "&$url'><i class='bi bi-chevron-right'></i></a>";
                    }
                    ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include "../footer.php"; ?>

<script>
    function mostrarFiltros(){
        var caixa = document.getElementById("filtros");
        if(caixa.style.display == "block") {
            caixa.style.display = "none";
        } else {
            caixa.style.display = "block";
        }
    }
</script>

</body>
</html>