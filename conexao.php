<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "livraria";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if($conexao->connect_error){
    die("Erro na conexão");
}

session_start();

?>