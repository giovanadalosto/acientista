<?php

session_start();

if(!isset($_SESSION["id_usuario"])){
    header("Location: login.php");
    exit;
}

include "conexao.php";

if(!$_POST){
    header("Location: index.php");
    exit;
}

$id_usuario = (int) $_SESSION["id_usuario"];
$id_oportunidade = (int) $_POST["id_oportunidade"];
$id_lista = (int) $_POST["id_lista"];
$nome_nova = trim($_POST["nova_lista"]);
$nome_nova = mysqli_real_escape_string($conexao, $nome_nova);

$volta = "detalhes.php?id=" . $id_oportunidade . "&lista=";

$res = mysqli_query($conexao, "SELECT id_oportunidade FROM oportunidade WHERE id_oportunidade=$id_oportunidade AND status='aprovada'");
if(mysqli_num_rows($res) == 0){
    header("Location: index.php");
    exit;
}

if($nome_nova != ""){

    $res = mysqli_query($conexao, "SELECT id_lista FROM lista WHERE nome=$nome_nova' AND fk_id_usuario=$id_usuario");

    if(mysqli_num_rows($res) > 0){
        $linha = mysqli_fetch_assoc($res);
        $id_lista = $linha["id_lista"];
    } else {
        mysqli_query($conexao, "INSERT INTO lista (nome, fk_id_usuario) VALUES ('$nome_nova', $id_usuario)");
        $id_lista = mysqli_insert_id($conexao);
    }
}

if($id_lista == 0){
    header("Location: " . $volta . "vazio");
}

$res = mysqli_query($conexao, "SELECT id_lista FROM lista WHERE id_lista=$id_lista AND fk_id_usuario=$id_usuario");
if(mysqli_num_rows($res) == 0){
    header("Location: " . $volta . "erro");
    exit;
}

$res = mysqli_query($conexao, "SELECT fk_id_lista FROM guarda WHERE fk_id_lista=$id_lista AND fk_id_oportunidade=$id_oportunidade");
if(mysqli_num_rows($res) > 0){
    header("Location: " . $volta . "repetida");
    exit;
}

mysqli_query($conexao, "INSERT INTO guarda (fk_id_lista, fk_id_oportunidade) VALUES ($id_lista, $id_oportunidade)");

if(mysqli_affected_rows($conexao) > 0){
    header("Location: " . $volta . "ok");
} else {
    header("Location: " . $volta . "erro");
}
exit;

?>