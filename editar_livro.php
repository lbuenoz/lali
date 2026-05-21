<?php
include("conexao.php");

$id = $_GET['id'];

$livro = $conexao->query("SELECT * FROM tudo WHERE id='$id'")->fetch_assoc();

if(isset($_POST['editar'])){

    $nome = $_POST['nome'];
    $genero = $_POST['genero'];
    $autor = $_POST['autor'];
    $estrelas = $_POST['estrelas'];

    $sql = "UPDATE tudo SET
    nome_livro='$nome',
    genero='$genero',
    autor='$autor',
    estrelas='$estrelas'
    WHERE id='$id'";

    $conexao->query($sql);

    header("Location: perfil.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>✏️ Editar Livro</h1>

<form method="POST">

<input type="text" name="nome" value="<?php echo $livro['nome_livro']; ?>">

<input type="text" name="genero" value="<?php echo $livro['genero']; ?>">

<input type="text" name="autor" value="<?php echo $livro['autor']; ?>">

<select name="estrelas">

<?php
for($i=0;$i<=5;$i++){
?>

<option value="<?php echo $i; ?>"
<?php if($livro['estrelas']==$i) echo "selected"; ?>>
<?php echo $i; ?>
</option>

<?php } ?>

</select>

<button name="editar">Salvar</button>

</form>

</div>

</body>
</html>