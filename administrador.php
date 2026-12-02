<?php

session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: index.php");
    exit;
}

include "conexao.php";

$total_oportunidades = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade WHERE status='aprovada'"));
$total_usuarios = mysqli_num_rows(mysqli_query($conexao, "SELECT id_usuario FROM usuario"));
$total_analise = mysqli_num_rows(mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade WHERE status='analise'"));

$dias = array();
$qtd_por_dia = array();

for($i = 6; $i >= 0; $i--){
    $data = date("Y-m-d", strtotime("-$i days"));

    $sql = "SELECT id_oportunidade FROM oportunidade WHERE DATE(data_cadastro) = '$data'";
    $quantidade = mysqli_num_rows(mysqli_query($conexao, $sql));

    $dias[] = date("d/m", strtotime($data));
    $qtd_por_dia[] = $quantidade;
}

$nomes_categorias = array();
$qtd_por_categoria = array();

$sql = "SELECT c.nome, COUNT(o.id_oportunidade) AS qtd FROM categoria c LEFT JOIN oportunidade o ON o.fk_id_categoria = c.id_categoria AND o.status = 'aprovada' GROUP BY c.id_categoria, c.nome";
$res_categorias = mysqli_query($conexao, $sql);

while($linha = mysqli_fetch_assoc($res_categorias)){
    $nomes_categorias[] = $linha["nome"];
    $qtd_por_categoria[] = (int) $linha["qtd"];
}

$cores = array("#4285f4", "#b08df2", "#f2b26b", "#fcd34d", "#e5186e", "#34a853", "#ea4335", "#46bdc6", "#7baaf7", "#a142f4");

$sql = "SELECT o.*, u.nome AS autor FROM oportunidade o JOIN usuario u ON u.id_usuario = o.fk_id_usuario_cadastrou WHERE o.status = 'analise' ORDER BY o.id_oportunidade DESC LIMIT 5";
$res_pendentes = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Administração</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    
<div class="adm-layout">

    <aside class="adm-sidebar">
        <a href="index.php" class="adm-logo">&lt;? A cientistA</a>
        <nav>
            <a href="administrador.php" class="ativo"><i class="bi bi-house"></i> Geral</a>
            <a href="analise.php"><i class="bi bi-clipboard-check"></i> Análise</a>
            <a href="usuarios/usuario.php"><i class="bi bi-people"></i> Usuários</a>
            <a href="oportunidades/oportunidade.php"><i class="bi bi-lightbulb"></i> Oportunidades</a>
            <a href="categorias/categorias.php"><i class="bi bi-grid"></i> Categorias</a>
        </nav>
    </aside>

    <div class="adm-conteudo">

        <div class="adm-topo">
            <div class="adm-breadcrumb">
                <strong> Administrador </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

        <div class="adm-indicadores">

            <a href="oportunidades/oportunidade.php" class="indicador rosa">
                <div class="icone"><i class="bi bi-lightbulb"></i></div>
                <div>
                    <span class="rotulo">Oportunidades<br>cadastradas</span>
                    <span class="numero"><?php echo $total_oportunidades; ?></span>
                </div>
                <i class="bi bi-chevron-right seta-card"></i>
            </a>

            <a href="usuarios/usuario.php" class="indicador amarelo">
                <div class="icone"><i class="bi bi-people"></i></div>
                <div>
                    <span class="rotulo">Usuários<br>cadastrados</span>
                    <span class="numero"><?php echo $total_usuarios; ?></span>
                </div>
                <i class="bi bi-chevron-right seta-card"></i>
            </a>

            <a href="analise.php" class="indicador roxo">
                <div class="icone"><i class="bi bi-clipboard-check"></i></div>
                <div>
                    <span class="rotulo">Oportunidades<br>em análise</span>
                    <span class="numero"><?php echo $total_analise; ?></span>
                </div>
                <i class="bi bi-chevron-right seta-card"></i>
            </a>

        </div>

        <div class="adm-graficos">

            <div class="adm-caixa">
                <h2>Oportunidades cadastradas nos últimos 7 dias</h2>
                <div class="grafico">
                    <canvas id="grafico-barras"></canvas>
                </div>
            </div>

            <div class="adm-caixa">
                <h2>Oportunidades por categoria</h2>
                <div class="grafico">
                    <canvas id="grafico-rosca"></canvas>
                </div>
            </div>

        </div>

        <div class="adm-tabela-caixa">
            <h2>Oportunidades pendentes</h2>

            <div class="tabela-rolagem">
                <table class="adm-tabela">
                    <thead>
                        <tr>
                            <th>Usuário</th>
                            <th>Oportunidade</th>
                            <th>Data cadastro</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(mysqli_num_rows($res_pendentes) == 0){
                            echo "<tr><td colspan='4'>Nenhuma oportunidade pendente.</td></tr>";
                        }

                        while($p = mysqli_fetch_assoc($res_pendentes)){
                            $data_cadastro = date("d/m/Y", strtotime($p['data_cadastro']));

                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($p['autor']) . "</td>";
                            echo "<td><a href='detalheanalise.php?id=" . $p['id_oportunidade'] . "' class='celula-midia'>";
                            if($p['foto'] != ""){
                                echo "<img src='oportunidades/uploads/" . $p['foto'] . "' class='foto-grande' alt='Foto da oportunidade'>";
                            } else {
                                echo "<div style='flex-shrink:0; width:116px; height:68px; background:#d9d9d9; border-radius:6px;'></div>";
                            }
                            echo "<span>" . htmlspecialchars($p['nome']) . "</span>";
                            echo "</a></td>";
                            echo "<td>" . $data_cadastro . "</td>";
                            echo "<td><span class='status analise'>Em análise</span></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>
    
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById("grafico-barras"), {
            type: "bar",
            data: {
                labels: <?php echo json_encode($dias); ?>,
                datasets: [{
                    data: <?php echo json_encode($qtd_por_dia); ?>,
                    backgroundColor: "#555555"
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        new Chart(document.getElementById("grafico-rosca"), {
            type: "doughnut",
            data: {
                labels: <?php echo json_encode($nomes_categorias); ?>,
                datasets: [{
                    data: <?php echo json_encode($qtd_por_categoria); ?>,
                    backgroundColor: <?php echo json_encode($cores); ?>
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: "50%",
                plugins: { legend: { position: "bottom" } }
            }
        });
    </script>

</body>
</html>