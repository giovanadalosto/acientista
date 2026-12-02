<?php
session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: index.php");
    exit;
}

include "conexao.php";

$total_geral = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade"));

$total_aprovadas = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade WHERE status='aprovada'"));

$total_rejeitadas = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade WHERE status='rejeitada'"));

$total_pendentes = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade WHERE status='analise'"));

$busca = "";
$filtro = "";
$pagina = 1;

if(isset($_GET["busca"])){
    $busca = $_GET["busca"];
}

if(isset($_GET["filtro"])){
    $filtro = $_GET["filtro"];
}

if(isset($_GET["pagina"])){
    $pagina = (int) $_GET["pagina"];
}

if($pagina < 1){
    $pagina = 1;
}

$busca_sql = mysqli_real_escape_string($conexao, $busca);
$filtro_sql = mysqli_real_escape_string($conexao, $filtro);

$sql = "SELECT o.*, u.nome AS autor FROM oportunidade o JOIN usuario u ON u.id_usuario = o.fk_id_usuario_cadastrou WHERE (o.nome LIKE '%$busca_sql%' OR u.nome LIKE '%$busca_sql%')";

if($filtro_sql != ""){
    $sql = $sql . " AND o.status = '$filtro_sql'";
}

$sql = $sql . " ORDER BY o.id_oportunidade DESC";

$total = mysqli_num_rows(mysqli_query($conexao, $sql));
$total_paginas = ceil($total / 10);

$inicio = ($pagina - 1) * 10;
$resultado = mysqli_query($conexao, $sql . " LIMIT $inicio, 10");
$mostrando = mysqli_num_rows($resultado);

$url = "busca=" . urlencode($busca) . "&filtro=" . urlencode($filtro);

$estilo_filtros = "";
if($filtro != ""){
    $estilo_filtros = "style='display:block'";
}

function cortar($texto, $tamanho){
    return mb_strimwidth($texto, 0, $tamanho, "...");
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
    <link rel="stylesheet" href="css/analise.css">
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
                <a href="administrador.php"> Administrador </a> / <strong> Análise </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

        <div class="analise-resumo">
            <h2><i class="bi bi-clipboard-check"></i> Status de aprovações </h2>

            <div class="resumo-itens">
                <div class="resumo-item">
                    <span class="rotulo">Total</span>
                    <span class="numero"><?php echo $total_geral; ?></span>
                </div>
                <div class="resumo-item">
                    <span class="rotulo">Aprovadas</span>
                    <span class="numero"><?php echo $total_aprovadas; ?></span>
                </div>
                <div class="resumo-item">
                    <span class="rotulo">Rejeitadas</span>
                    <span class="numero"><?php echo $total_rejeitadas; ?></span>
                </div>
                <div class="resumo-item">
                    <span class="rotulo">Pendentes</span>
                    <span class="numero"><?php echo $total_pendentes; ?></span>
                </div>
            </div>
        </div>

        <form action="" method="get">

        <div class="lista-ferramentas">
            <div class="busca-lista">
                <i class="bi bi-search"></i>
                <input type="text" name="busca" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Pesquisar">
            </div>

            <button type="button" class="botao-filtros" onclick="mostrarFiltros()">
                <i class="bi bi-funnel"></i> Filtros
            </button>
        </div>

        <div class="caixa-filtros" id="filtros" <?php echo $estilo_filtros; ?>>

            <div>
                Status: <br>
                <select name="filtro">
                    <option value="">Todos</option>
                    <option value="aprovada" <?php if($filtro == "aprovada"){ echo "selected"; } ?>>Aprovada</option>
                    <option value="rejeitada" <?php if($filtro == "rejeitada"){ echo "selected"; } ?>>Rejeitada</option>
                    <option value="analise" <?php if($filtro == "analise"){ echo "selected"; } ?>>Em análise</option>
                </select>
            </div>

            <div>
                <button type="submit" class="botao-aplicar">Aplicar</button>
                <a href="analise.php" class="limpar">Limpar</a>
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
                            <th>País</th>
                            <th>Local</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while($dados = mysqli_fetch_assoc($resultado)){

                            $texto_status = "Em análise";
                            if($dados['status'] == "aprovada"){
                                $texto_status = "Aprovada";
                            }
                            if($dados['status'] == "rejeitada"){
                                $texto_status = "Rejeitada";
                            }

                            $data_inicio = "-";
                            if($dados['data_inicio'] != ""){
                                $data_inicio = date("d/m/Y", strtotime($dados['data_inicio']));
                            }

                            $data_termino = "-";
                            if($dados['data_termino'] != ""){
                                $data_termino = date("d/m/Y", strtotime($dados['data_termino']));
                            }

                            echo "<tr>";
                            echo "<td>" . $dados['id_oportunidade'] . "</td>";
                            echo "<td>" . htmlspecialchars(cortar($dados['nome'], 25)) . "</td>";
                            echo "<td>" . htmlspecialchars(cortar($dados['autor'], 12)) . "</td>";
                            echo "<td>" . date("d/m/Y", strtotime($dados['data_cadastro'])) . "</td>";
                            echo "<td>" . $data_inicio . "</td>";
                            echo "<td>" . $data_termino . "</td>";
                            echo "<td>" . date("d/m/Y", strtotime($dados['prazo_inscricao'])) . "</td>";
                            echo "<td>" . $dados['pais'] . "</td>";
                            echo "<td>" . htmlspecialchars(cortar($dados['local'], 12)) . "</td>";
                            echo "<td><span class='status " . $dados['status'] . "'>" . $texto_status . "</span></td>";
                            echo "<td><div class='acoes'>";
                            echo "<a href='detalheanalise.php?id=" . $dados['id_oportunidade'] . "'><i class='bi bi-eye'></i></a>";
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