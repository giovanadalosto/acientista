<?php
// Realiza a conexão com o Banco de Dados
$bdServidor = 'localhost'; 
$bdUsuario = 'root'; 
$bdSenha = ''; // Sem senha
$bdBanco = 'acientista';

mysqli_report(MYSQLI_REPORT_OFF); // Desativa as notificações de erro automáticas (exceções) do driver do MySQL. Impede que o PHP interrompa o script abruptamente com uma tela de erro do sistema caso a conexão falhe, permitindo que você trate o erro manualmente logo abaixo. Juro que isso não foi IA, eu copiei da internet em uma pesquisa......
$conexao = @mysqli_connect($bdServidor, $bdUsuario, $bdSenha, 
$bdBanco); // O @ no início é um operador de supressão de erro. Serve para esconder qualquer aviso visual que o PHP jogaria na tela caso a conexão falhasse.

if (!$conexao) {
    echo('Erro de conexão: ' . 
        mysqli_connect_error());
    die();
}

?>