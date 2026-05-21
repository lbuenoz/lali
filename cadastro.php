<?php
include("conexao.php");

$msg = "";

if(isset($_POST['cadastrar'])){

    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $username = $_POST['username'];
    $descricao = $_POST['descricao'];

    $verifica = $conexao->query("SELECT * FROM tudo WHERE username='$username'");

    if($verifica->num_rows > 0){
        $msg = "Esse username já existe!";
    } else {

        $sql = "INSERT INTO tudo(email, senha, username, descricao)
        VALUES('$email','$senha','$username','$descricao')";

        if($conexao->query($sql)){
            header("Location: login.php");
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>🌸 Cadastro 🌸</h1>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="username" placeholder="Username" required>

        <textarea name="descricao" placeholder="Descrição"></textarea>

        <input type="password" name="senha" placeholder="Senha" required>

        <button name="cadastrar">Cadastrar</button>

    </form>

    <p><?php echo $msg; ?></p>

    <p>Já possui conta? <a href="login.php">Login</a></p>
</div>

</body>
</html>