<?php

session_start();

if(!isset($_SESSION["tipo_usuario"]) or $_SESSION["tipo_usuario"] != 1){
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

$msg = '';

if($_POST){

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $categoria = $_POST['categoria'];
    $data_inicio = $_POST['data_inicio'];
    $data_termino = $_POST['data_termino'];
    $prazo_inscricao = $_POST['prazo_inscricao'];
    $pais = $_POST['pais'];
    $estado = $_POST['estado'];
    $local = $_POST['local'];
    $link = $_POST['link'];
    
    $id_usuario = $_SESSION['id_usuario'];

    $foto = '';
    if($_FILES['foto']['name'] != ''){
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }

    $exclusivo = 0;
    if(isset($_POST['exclusivo'])){
        $exclusivo = 1;
    }

    if($estado == ""){
        $estado_sql  = "NULL";
    } else {
        $estado_sql ="'$estado'";
    }

    $sql = "INSERT INTO oportunidade (nome, descricao, fk_id_categoria, data_inicio, data_termino, prazo_inscricao, pais, estado, local, link, foto, exclusivo, fk_id_usuario_cadastrou, status, fk_id_usuario_aprovou) VALUES ('$nome', '$descricao', '$categoria', '$data_inicio', '$data_termino', '$prazo_inscricao', '$pais', $estado_sql, '$local', '$link', '$foto', '$exclusivo', '$id_usuario', 'aprovada', '$id_usuario')";

    mysqli_query($conexao, $sql);

    if(mysqli_affected_rows($conexao)>0){ 
        $msg = "Cadastro efetuado com sucesso.";
    } else {
        // mysqli_error exibe o erro real retornado pelo banco de dados
        $msg = "Falha ao cadastrar. Erro: " . mysqli_error($conexao);
    }

}

$paises = array(
    'Afeganistão', 'África do Sul', 'Albânia', 'Alemanha', 'Andorra', 'Angola', 'Antígua e Barbuda', 'Arábia Saudita', 'Argélia', 'Argentina', 'Armênia', 'Austrália', 'Áustria', 'Azerbaijão', 'Bahamas', 'Bangladesh', 'Barbados', 'Bahrein', 'Bélgica', 'Belize', 'Benim', 'Bielorrússia', 'Bolívia', 'Bósnia e Herzegovina', 'Botsuana', 'Brasil', 'Brunei', 'Bulgária', 'Burquina Faso', 'Burundi', 'Butão', 'Cabo Verde', 'Camarões', 'Camboja', 'Canadá', 'Catar', 'Cazaquistão', 'Chade', 'Chile', 'China', 'Chipre', 'Colômbia', 'Comores', 'Congo-Brazzaville', 'Coreia do Norte', 'Coreia do Sul', 'Costa do Marfim', 'Costa Rica', 'Croácia', 'Cuba', 'Dinamarca', 'Djibuti', 'Dominica', 'Egito', 'El Salvador', 'Emirados Árabes Unidos', 'Equador', 'Eritreia', 'Eslováquia', 'Eslovênia', 'Espanha', 'Estado da Palestina', 'Estados Unidos', 'Estônia', 'Eswatini', 'Etiópia', 'Fiji', 'Filipinas', 'Finlândia', 'França', 'Gabão', 'Gâmbia', 'Gana', 'Geórgia', 'Granada', 'Grécia', 'Guatemala', 'Guiana', 'Guiné', 'Guiné Equatorial', 'Guiné-Bissau', 'Haiti', 'Honduras', 'Hungria', 'Iêmen', 'Ilhas Marshall', 'Ilhas Salomão', 'Índia', 'Indonésia', 'Irã', 'Iraque', 'Irlanda', 'Islândia', 'Israel', 'Itália', 'Jamaica', 'Japão', 'Jordânia', 'Kiribati', 'Kuwait', 'Laos', 'Lesoto', 'Letônia', 'Líbano', 'Libéria', 'Líbia', 'Liechtenstein', 'Lituânia', 'Luxemburgo', 'Macedônia do Norte', 'Madagascar', 'Malásia', 'Malaui', 'Maldivas', 'Mali', 'Malta', 'Marrocos', 'Maurícia', 'Mauritânia', 'México', 'Micronésia', 'Moçambique', 'Moldávia', 'Mônaco', 'Mongólia', 'Montenegro', 'Myanmar', 'Namíbia', 'Nauru', 'Nepal', 'Nicarágua', 'Níger', 'Nigéria', 'Noruega', 'Nova Zelândia', 'Omã', 'Países Baixos', 'Palau', 'Panamá', 'Papua-Nova Guiné', 'Paquistão', 'Paraguai', 'Peru', 'Polônia', 'Portugal', 'Quênia', 'Quirguistão', 'Reino Unido', 'República Centro-Africana', 'República Checa', 'República Democrática do Congo', 'República Dominicana', 'Romênia', 'Ruanda', 'Rússia', 'Samoa', 'San Marino', 'Santa Lúcia', 'São Cristóvão e Neves', 'São Tomé e Príncipe', 'São Vicente e Granadinhas', 'Senegal', 'Serra Leoa', 'Sérvia', 'Seicheles', 'Singapura', 'Síria', 'Somália', 'Sri Lanka', 'Sudão', 'Sudão do Sul', 'Suécia', 'Suíça', 'Suriname', 'Tailândia', 'Taiwan', 'Tajiquistão', 'Tanzânia', 'Togo', 'Tonga', 'Trinidad e Tobago', 'Tunísia', 'Turcomenistão', 'Turquia', 'Tuvalu', 'Ucrânia', 'Uganda', 'Uruguai', 'Uzbequistão', 'Vanuatu', 'Vaticano', 'Venezuela', 'Vietnã', 'Zâmbia', 'Zimbábue'
);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Oportunidade</title>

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
                <a href="../administrador.php"> Administrador </a> / <a href="oportunidade.php"> Oportunidades </a> / <strong> Cadastrar oportunidade </strong>
            </div>
            <div class="adm-usuario">
                <span>Olá, <?php echo $_SESSION["nome"]; ?></span>
                <a href="../logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>

    <h1 class="lista-titulo">Cadastrar oportunidade</h1>

    <?php
    if($msg != ""){
        echo "<div class='adm-mensagem'>" . $msg . "</div>";
    }
    ?>

    <form class="form-editar" action="" method="post" enctype="multipart/form-data">
        <div class="form-colunas">
            <div>
                <label>Nome:</label>
                <input type="text" name="nome" placeholder="Insira o nome da oportunidade" required>

                <label>Data de início:</label>
                <input type="date" name="data_inicio" required>

                <label>País:</label>
                <select name="pais" required>
                    <option value="">Selecione o país</option>
                    <?php
                    foreach($paises as $p){
                        echo "<option value='$p'>$p</option>";
                    }
                    ?>
                </select>

                <label>Local:</label>
                <input type="text" name="local" placeholder="Insira o local" required>
            </div>

            <div>
                <label>Prazo de inscrição:</label>
                <input type="date"  name="prazo_inscricao" required>

                <label>Data de término:</label>
                <input type="date" name="data_termino" required>

                <label>Estado (apenas se for no Brasil):</label>
                <input type="text" name="estado" placeholder="Insira o estado">

                <label>Link:</label>
                <input type="text" name="link" placeholder="Insira o link" required>
            </div>

            </div>

            <label>Descrição:</label>
            <textarea name="descricao" placeholder="Insira a descrição da oportunidade" required></textarea>

            <div class="form-colunas">

            <div class="area-foto">
                <label>Foto:</label>
                <input type="file" name="foto" accept="image/*" class="campo-arquivo" required>
            </div>

            <div>
                <label>Categorias:</label>
                <?php
                $res_categoria = mysqli_query($conexao, "SELECT * FROM categoria");
                while($linha = mysqli_fetch_assoc($res_categoria)){
                    echo "<label class='opcao'><input type='radio' name='categoria' value='" . $linha['id_categoria'] . "' required> " . $linha['nome'] . "</label>";
                }
                ?>

                <label class="opcao">
                    <input type="checkbox" name="exclusivo" value="1">
                    Exclusivo para mulheres
                </label>
            </div>

        </div>

        <div class="form-botoes">
            <button type="submit" class="btn btn-rosa">Cadastrar</button>
            <a href="oportunidade.php" class="btn btn-neutro">Voltar</a>
        </div>
        
    </form>

    </div>
</div>

<?php include "../footer.php"; ?>

</body>
</html>