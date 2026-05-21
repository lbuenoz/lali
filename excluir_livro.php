<?php
include("conexao.php");

$id = $_GET['id'];

$conexao->query("DELETE FROM tudo WHERE id='$id'");

header("Location: perfil.php");
?>