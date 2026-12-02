<?php
session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

// Busca, filtro e página que vem pela url de acordo com o que o usuario preencher
$busca = "";
$filtro = "";
$pagina = "1";

if(isset($_GET["busca"])){
    $busca = $_GET["busca"];
}

if(isset($_GET["filtro"])){
    $filtro = $_GET["filtro"];
}

if(isset($_GET["pagina"])){
    $pagina = $_GET["pagina"];
}

// Monta o sql que vai buscar la no phpmyadmin as coisas
$sql = "SELECT * FROM usuario WHERE (nome LIKE '%$busca%' OR email LIKE '%$busca%')";

if($filtro == "admin"){
    $sql = $sql . " AND tipo_usuario = 1";
}

if($filtro == "comum"){
    $sql = $sql . " AND tipo_usuario = 0";
}

$total = mysqli_num_rows(mysqli_query($conexao, $sql));
$total_paginas = ceil($total / 10);

$inicio = ($pagina - 1) * 10;
$resultado = mysqli_query($conexao, $sql . " LIMIT $inicio, 10");
$mostrando = mysqli_num_rows($resultado);

$url = "busca=$busca&filtro=$filtro";

$estilo_filtros = "";
if($filtro != ""){
    $estilo_filtros = "style='display:block'";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>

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
        <a href="../index.php" class="adm-logo">&lt;? A cientistA </a>
        <nav>
            <a href="../administrador.php"><i class="bi bi-house"></i> Geral</a>
            <a href="../analise.php"><i class="bi bi-clipboard-check"></i> Análise</a>
            <a href="usuario.php" class="ativo"><i class="bi bi-people"></i> Usuários</a>
            <a href="../oportunidades/oportunidade.php"><i class="bi bi-lightbulb"></i> Oportunidades</a>
            <a href="../categorias/categorias.php"><i class="bi bi-grid"></i> Categorias</a>
        </nav>
    </aside>

    <div class="adm-conteudo">

        <div class="adm-topo">
            <div class="adm-breadcrumb">
                <a href="../administrador.php"> Administrador </a> / <strong> Usuários </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="../logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

    <h1 class="lista-titulo"> Lista de usuários</h1>

    <form action="" method="get">

    <div class="lista-ferramentas">
        <div class="busca-lista">
            <i class="bi bi-search"></i>
            <input type="text" name="busca" value="<?php echo $busca; ?>" placeholder="Pesquisar">
        </div>

        <button type="button" class="botao-filtros" onclick="mostrarFiltros()">
            <i class="bi bi-funnel"></i> Filtros
        </button>

        <a class="btn btn-rosa" href="cadastrarusuario.php"> Cadastrar usuário </a>
    </div>

    <div class="caixa-filtros" id="filtros" <?php echo $estilo_filtros; ?>>

    <div>
        Status: <br>
        <select name="filtro">
            <option value="">Todos</option>
            <option value="admin" <?php if($filtro == "admin"){ echo "selected"; } ?>>Admin</option>
            <option value="comum" <?php if($filtro == "comum"){ echo "selected"; } ?>>Comum</option>
    </select>
    </div>

    <div>
        <button type="submit" class="botao-aplicar">Aplicar</button>
        <a href="usuario.php" class="limpar">Limpar</a>
    </div>

    </div>
    </form>

    <div class="lista-caixa">
        <div class="tabela-rolagem">
            <table class="adm-tabela listagem">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($dados = mysqli_fetch_assoc($resultado)){
                        $tipo_usuario = "Comum";
                        if($dados['tipo_usuario'] == 1){
                            $tipo_usuario = "Admin";
                        }

                        echo "<tr>";
                        echo "<td class='centro'>" . $dados['id_usuario'] . "</td>";
                        echo "<td>" . $dados['nome'] . "</td>";
                        echo "<td>" . $dados['email'] . "</td>";
                        echo "<td class='centro'>" . $tipo_usuario . "</td>";
                        echo "<td><div class='acoes'>";
                        echo "<a href='editarusuario.php?id=" . $dados['id_usuario'] . "'><i class='bi bi-pencil-square'></i></a>";
                        echo "<a class='excluir' href='deletarusuario.php?id=" . $dados['id_usuario'] . "' onclick=\"return confirm('Excluir este usuário?');\"><i class='bi bi-trash'></i></a>";
                        echo "</div></td>";
                        echo "</tr>";
                    }
                    ?>
                    </tbody>
            </table>
        </div>

        <div class="rodape-tabela">
            <span>Mostrando <?php echo $mostrando; ?> resultados</span>

            <div class="paginacao">
                <?php
                if($pagina > 1){
                    echo "<a href ='?pagina=" . ($pagina - 1) . "&$url'><i class='bi bi-chevron-left'></i></a>";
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