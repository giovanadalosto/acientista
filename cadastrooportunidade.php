<?php

session_start();

if(!isset($_SESSION["id_usuario"])){
    header("Location: login.php");
    exit;
}

include "conexao.php";

$msg = "";

if($_POST){

    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
    $categoria = (int) $_POST['categoria'];
    $data_inicio = $_POST['data_inicio'];
    $data_termino = $_POST['data_termino'];
    $prazo = $_POST['prazo'];
    $pais = mysqli_real_escape_string($conexao, $_POST['pais']);
    $local = mysqli_real_escape_string($conexao, $_POST['local']);
    $link = mysqli_real_escape_string($conexao, $_POST['link']);
    $id_usuario = (int) $_SESSION['id_usuario'];

    $estado = "";
    if(isset($_POST['estado'])){
        $estado = $_POST['estado'];
    }

    $estado_sql = "NULL";
    if($estado != ""){
        $estado_sql = "'" . mysqli_real_escape_string($conexao, $estado) . "'";
    }

    $inicio_sql = "NULL";
    if($data_inicio != ""){
        $inicio_sql = "'$data_inicio'";
    }

    $termino_sql = "NULL";
    if($data_termino != ""){
        $termino_sql = "'$data_termino'";
    }

    $exclusivo = 0;
    if(isset($_POST['exclusivo'])){
        $exclusivo = 1;
    }

    $foto = "";
    $pode_cadastrar = true;

    if($_FILES['foto']['name'] != ""){
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidas = array("jpg", "jpeg", "png", "webp", "gif");

        if(in_array($extensao, $permitidas)){
            $foto = time() . "_" . rand(100, 999) . "." . $extensao;
            if(!move_uploaded_file($_FILES['foto']['tmp_name'], "oportunidades/uploads/" . $foto)){
                $pode_cadastrar = false;
                $msg = "Não foi possível salvar a foto.";
            }
        } else {
            $pode_cadastrar = false;
            $msg = "A foto precisa ser uma imagem (jpg, png, webp ou gif).";
        }
    }

    if($pode_cadastrar){
        $sql = "INSERT INTO oportunidade (nome, descricao, fk_id_categoria, data_inicio, data_termino, prazo_inscricao, pais, estado, local, link, foto, exclusivo, fk_id_usuario_cadastrou)
                VALUES ('$nome', '$descricao', '$categoria', $inicio_sql, $termino_sql, '$prazo', '$pais', $estado_sql, '$local', '$link', '$foto', '$exclusivo', '$id_usuario')";
        mysqli_query($conexao, $sql);

        if(mysqli_affected_rows($conexao) > 0){
            $msg = "Oportunidade enviada com sucesso! Ela será analisada antes de aparecer no site.";
        } else {
            $msg = "Falha ao cadastrar. Erro: " . mysqli_error($conexao);
        }
    }
}

$paises = array(
    'Afeganistão', 'África do Sul', 'Albânia', 'Alemanha', 'Andorra', 'Angola', 'Antígua e Barbuda', 'Arábia Saudita', 'Argélia', 'Argentina', 'Armênia', 'Austrália', 'Áustria', 'Azerbaijão', 'Bahamas', 'Bangladesh', 'Barbados', 'Bahrein', 'Bélgica', 'Belize', 'Benim', 'Bielorrússia', 'Bolívia', 'Bósnia e Herzegovina', 'Botsuana', 'Brasil', 'Brunei', 'Bulgária', 'Burquina Faso', 'Burundi', 'Butão', 'Cabo Verde', 'Camarões', 'Camboja', 'Canadá', 'Catar', 'Cazaquistão', 'Chade', 'Chile', 'China', 'Chipre', 'Colômbia', 'Comores', 'Congo-Brazzaville', 'Coreia do Norte', 'Coreia do Sul', 'Costa do Marfim', 'Costa Rica', 'Croácia', 'Cuba', 'Dinamarca', 'Djibuti', 'Dominica', 'Egito', 'El Salvador', 'Emirados Árabes Unidos', 'Equador', 'Eritreia', 'Eslováquia', 'Eslovênia', 'Espanha', 'Estado da Palestina', 'Estados Unidos', 'Estônia', 'Eswatini', 'Etiópia', 'Fiji', 'Filipinas', 'Finlândia', 'França', 'Gabão', 'Gâmbia', 'Gana', 'Geórgia', 'Granada', 'Grécia', 'Guatemala', 'Guiana', 'Guiné', 'Guiné Equatorial', 'Guiné-Bissau', 'Haiti', 'Honduras', 'Hungria', 'Iêmen', 'Ilhas Marshall', 'Ilhas Salomão', 'Índia', 'Indonésia', 'Irã', 'Iraque', 'Irlanda', 'Islândia', 'Israel', 'Itália', 'Jamaica', 'Japão', 'Jordânia', 'Kiribati', 'Kuwait', 'Laos', 'Lesoto', 'Letônia', 'Líbano', 'Libéria', 'Líbia', 'Liechtenstein', 'Lituânia', 'Luxemburgo', 'Macedônia do Norte', 'Madagascar', 'Malásia', 'Malaui', 'Maldivas', 'Mali', 'Malta', 'Marrocos', 'Maurícia', 'Mauritânia', 'México', 'Micronésia', 'Moçambique', 'Moldávia', 'Mônaco', 'Mongólia', 'Montenegro', 'Myanmar', 'Namíbia', 'Nauru', 'Nepal', 'Nicarágua', 'Níger', 'Nigéria', 'Noruega', 'Nova Zelândia', 'Omã', 'Países Baixos', 'Palau', 'Panamá', 'Papua-Nova Guiné', 'Paquistão', 'Paraguai', 'Peru', 'Polônia', 'Portugal', 'Quênia', 'Quirguistão', 'Reino Unido', 'República Centro-Africana', 'República Checa', 'República Democrática do Congo', 'República Dominicana', 'Romênia', 'Ruanda', 'Rússia', 'Samoa', 'San Marino', 'Santa Lúcia', 'São Cristóvão e Neves', 'São Tomé e Príncipe', 'São Vicente e Granadinhas', 'Senegal', 'Serra Leoa', 'Sérvia', 'Seicheles', 'Singapura', 'Síria', 'Somália', 'Sri Lanka', 'Sudão', 'Sudão do Sul', 'Suécia', 'Suíça', 'Suriname', 'Tailândia', 'Taiwan', 'Tajiquistão', 'Tanzânia', 'Togo', 'Tonga', 'Trinidad e Tobago', 'Tunísia', 'Turcomenistão', 'Turquia', 'Tuvalu', 'Ucrânia', 'Uganda', 'Uruguai', 'Uzbequistão', 'Vanuatu', 'Vaticano', 'Venezuela', 'Vietnã', 'Zâmbia', 'Zimbábue'
);

$estados = array(
    'Acre', 'Alagoas', 'Amapá', 'Amazonas', 'Bahia', 'Ceará', 'Distrito Federal', 'Espírito Santo', 'Goiás', 'Maranhão', 'Mato Grosso', 'Mato Grosso do Sul', 'Minas Gerais', 'Pará', 'Paraíba', 'Paraná', 'Pernambuco', 'Piauí', 'Rio de Janeiro', 'Rio Grande do Norte', 'Rio Grande do Sul', 'Rondônia', 'Roraima', 'Santa Catarina', 'São Paulo', 'Sergipe', 'Tocantins'
);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A cientistA - Cadastro de Oportunidade</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Xmind:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/cadastrooportunidade.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

<?php include "header.php"; ?>

<main class="pagina-form">
    <div class="cartao cartao-largo">

        <h1>Cadastro de Oportunidade</h1>

        <?php
        if($msg != ""){
            echo '<p class="mensagem">' . $msg . '</p>';
        }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">

            <label for="nome">Nome da oportunidade: *</label>
            <input type="text" id="nome" name="nome" placeholder="Insira o nome da oportunidade" required>

            <label for="descricao">Descrição da oportunidade: *</label>
            <textarea id="descricao" name="descricao" maxlength="1000" placeholder="Insira a descrição da oportunidade (até 1000 caracteres)" required></textarea>

            <label>Categoria: *</label>
            <div class="grupo-categorias">
                <?php
                $res_categoria = mysqli_query($conexao, "SELECT * FROM categoria");
                while($c = mysqli_fetch_assoc($res_categoria)){
                    echo "<label class='opcao'>";
                    echo "<input type='radio' name='categoria' value='" . $c['id_categoria'] . "' required> " . $c['nome'];
                    echo "</label>";
                }
                ?>
            </div>

            <label class="upload" for="foto">
                <i class="bi bi-image"></i>
                <span>
                    Upload de foto
                    <small id="nome-arquivo">jpg, png, webp ou gif</small>
                </span>
            </label>
            <input type="file" id="foto" name="foto" accept="image/*" hidden>

            <label for="data_inicio">Data de início:</label>
            <input type="date" id="data_inicio" name="data_inicio">

            <label for="data_termino">Data de término:</label>
            <input type="date" id="data_termino" name="data_termino">

            <label for="prazo">Prazo de inscrição: *</label>
            <input type="date" id="prazo" name="prazo" required>

            <label for="pais">País: *</label>
            <select id="pais" name="pais" onchange="verificarPais()" required>
                <option value="">Nenhum selecionado</option>
                <?php
                foreach($paises as $p){
                    echo "<option value='$p'>$p</option>";
                }
                ?>
            </select>

            <label for="estado">Estado: *</label>
            <select id="estado" name="estado">
                <option value="">Nenhum selecionado</option>
                <?php
                foreach($estados as $e){
                    echo "<option value='$e'>$e</option>";
                }
                ?>
            </select>
            <p class="dica">Só é preciso escolher o estado se a oportunidade for no Brasil.</p>

            <label for="local">Local:</label>
            <input type="text" id="local" name="local" placeholder="Insira o nome do local">

            <label for="link">Link do site:</label>
            <input type="url" id="link" name="link" placeholder="Insira o link caso a oportunidade possua site">

            <label class="opcao-check">
                <input type="checkbox" name="exclusivo" value="1"> Exclusivo para mulheres?
            </label>

            <button type="submit" class="botao-principal">Cadastrar</button>

        </form>

    </div>
</main>

<?php include "footer.php"; ?>

<script>
    function verificarPais() {
        var pais = document.getElementById("pais").value;
        var estado = document.getElementById("estado");

        if (pais == "Brasil") {
            estado.disabled = false;
            estado.required = true;
        } else {
            estado.disabled = true;
            estado.required = false;
            estado.value = "";
        }
    }
    verificarPais();

    document.getElementById("foto").addEventListener("change", function () {
        var texto = document.getElementById("nome-arquivo");
        if (this.files.length > 0) {
            texto.textContent = this.files[0].name;
        } else {
            texto.textContent = "jpg, png, webp ou gif";
        }
    });
</script>

</body>
</html>