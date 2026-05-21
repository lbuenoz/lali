<?php
include("conexao.php");

if(isset($_POST['salvar'])){

    $nome = $_POST['nome'];
    $genero = $_POST['genero'];
    $autor = $_POST['autor'];
    $estrelas = $_POST['estrelas'];

    $email = $_SESSION['email'];

    $usuario = $conexao->query("SELECT * FROM tudo WHERE id='".$_SESSION['id']."'")->fetch_assoc();

    $sql = "INSERT INTO tudo(
        email,
        senha,
        username,
        descricao,
        nome_livro,
        genero,
        autor,
        estrelas
    ) VALUES(
        '".$usuario['email']."',
        '".$usuario['senha']."',
        '".$usuario['username']."',
        '".$usuario['descricao']."',
        '$nome',
        '$genero',
        '$autor',
        '$estrelas'
    )";

    $conexao->query($sql);

    header("Location: perfil.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Adicionar Livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>📚 Novo Livro</h1>

<form method="POST">

<input type="text" name="nome" placeholder="Nome do livro" required>

<input type="text" name="genero" placeholder="Gênero" required>

<input type="text" name="autor" placeholder="Autor" required>

<select name="estrelas">

<option>0</option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>

</select>

<button name="salvar">Salvar</button>

</form>

</div>

</body>
</html>