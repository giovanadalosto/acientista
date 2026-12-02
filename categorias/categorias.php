<?php
session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

$busca = "";
$pagina = "1";

if(isset($_GET["busca"])){
    $busca = $_GET["busca"];
}

if(isset($_GET["pagina"])){
    $pagina = $_GET["pagina"];
}

$sql = "SELECT * FROM categoria WHERE nome LIKE '%$busca%'";

$total = mysqli_num_rows(mysqli_query($conexao, $sql));
$total_paginas = ceil($total / 10);

$inicio = ($pagina - 1) * 10;
$resultado = mysqli_query($conexao, $sql . " LIMIT $inicio, 10");
$mostrando = mysqli_num_rows($resultado);

$url = "busca=$busca";

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias</title>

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
            <a href="../oportunidades/oportunidade.php"><i class="bi bi-lightbulb"></i> Oportunidades</a>
            <a href="../categorias/categorias.php" class="ativo"><i class="bi bi-grid"></i> Categorias</a>
        </nav>
    </aside>

    <div class="adm-conteudo">

        <div class="adm-topo">
            <div class="adm-breadcrumb">
                <a href="../administrador.php"> Administrador </a> / <strong> Categorias </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="../logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

        <h1 class="lista-titulo">Lista de categorias</h1>

        <form action="" method="get">

        <div class="lista-ferramentas">
            <div class="busca-lista">
                <i class="bi bi-search"></i>
                <input type="text" name="busca" value="<?php echo $busca; ?>" placeholder="Pesquisar">
            </div>

            <a class="btn btn-rosa" href="cadastrarcategoria.php">Cadastrar categoria</a>
        </div>
    </form>

    <div class="lista-caixa">
        <div class="tabela-rolagem">
            <table class="adm-tabela listagem">
                <thead>
                    <tr>
                        <th class="col-id">ID</th>
                        <th>Nome</th>
                        <th class="col-acoes"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($dados = mysqli_fetch_assoc($resultado)){
                        echo "<tr>";
                        echo "<td class='centro'>" . $dados['id_categoria'] . "</td>";
                        echo "<td class='col-nome'>"  . $dados['nome']. "</td>";
                        echo "<td><div class='acoes'>";
                        echo "<a href='editarcategoria.php?id=" . $dados['id_categoria'] . "'><i class='bi bi-pencil-square'></i></a>";
                        echo "<a class='excluir' href='deletarcategoria.php?id=" . $dados['id_categoria'] . "' onclick=\"return confirm('Excluir esta categoria?');\"><i class='bi bi-trash'></i></a>";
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

</body>
</html>