<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<header class="header">
    <a href="index.php" class="logo"> &lt;? A cientistA </a>
    <nav>

        <form class="pesquisa" id="pesquisa" action="oportunidades.php" method="get">
            <input type="text" name="busca" id="campo-busca" placeholder="Pesquise por oportunidades..." autocomplete="off">
            <button type="submit" class="pesquisa-botao" id="pesquisa-botao" aria-expanded="false">
                <span class="pesquisa-rotulo"> Pesquisar </span> <i class="bi bi-search"></i>
            </button>
        </form>

        <a href="oportunidades.php"> Oportunidades <i class="bi bi-stars"></i></a>

    <?php
    if (isset($_SESSION["nome"])) {
        echo '<a href="perfil.php"><i class="bi bi-person-circle"></i> ' . htmlspecialchars($_SESSION["nome"]) . '</a>';
        if (isset($_SESSION["tipo_usuario"])) {
            if ($_SESSION["tipo_usuario"] == 1) {
                echo '<a href="administrador.php"> Painel <i class="bi bi-gear"></i></a>';
            }
        }
        echo '<a href="logout.php"> Sair <i class="bi bi-box-arrow-right"></i></a>';
    } else {
        echo '<a href="login.php"> Log In <i class="bi bi-person-circle"></i></a>';
    }
    ?>
</nav>
</header>

<!-- Barra de pesquisa -->
<script>
    var form = document.getElementById("pesquisa");
    var botao = document.getElementById("pesquisa-botao");
    var campo = document.getElementById("campo-busca");

    function abrir() {
        form.classList.add("aberta");
        botao.setAttribute("aria-expanded", "true");
        campo.focus();
    }

    function fechar() {
        form.classList.remove("aberta");
        botao.setAttribute("aria-expanded", "false");
    }

    botao.addEventListener("click", function (e) {
        if (!form.classList.contains("aberta")) {
            e.preventDefault();
            abrir();
        } else if (campo.value.trim() == "") {
            e.preventDefault();
            fechar();
        }
    });

    document.addEventListener("click", function (e) {
        if (form.classList.contains("aberta") && !form.contains(e.target) && campo.value.trim() == "") {
            fechar();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key == "Escape" && form.classList.contains("aberta")) {
            campo.value = "";
            fechar();
            botao.focus();
        }
    });
</script>