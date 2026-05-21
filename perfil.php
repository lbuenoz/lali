<?php
include("conexao.php");

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

$id = $_SESSION['id'];

$usuario = $conexao->query("SELECT * FROM tudo WHERE id='$id'")->fetch_assoc();

$livros = $conexao->query("SELECT * FROM tudo WHERE email='".$usuario['email']."' AND nome_livro IS NOT NULL");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perfil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="topo">
<h2>🌸 <?php echo $usuario['username']; ?></h2>

<a href="logout.php">Sair</a>
</div>

<p><?php echo $usuario['descricao']; ?></p>

<a href="adicionar_livro.php">
<button>Adicionar Livro</button>
</a>

<?php while($livro = $livros->fetch_assoc()){ ?>

<div class="card">

<h3><?php echo $livro['nome_livro']; ?></h3>

<p><b>Autor:</b> <?php echo $livro['autor']; ?></p>

<p><b>Gênero:</b> <?php echo $livro['genero']; ?></p>

<p class="estrelas">
<?php
for($i=0; $i<$livro['estrelas']; $i++){
    echo "⭐";
}
?>
</p>

<a href="editar_livro.php?id=<?php echo $livro['id']; ?>">Editar</a>

|

<a href="excluir_livro.php?id=<?php echo $livro['id']; ?>">Excluir</a>

</div>

<?php } ?>

</div>

</body>
</html>