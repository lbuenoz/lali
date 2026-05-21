<?php
include("conexao.php");

$msg = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = $conexao->query("SELECT * FROM tudo WHERE email='$email'");

    if($sql->num_rows > 0){

        $usuario = $sql->fetch_assoc();

        if(password_verify($senha, $usuario['senha'])){

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['email'] = $usuario['email'];

            header("Location: perfil.php");

        } else {
            $msg = "Senha incorreta!";
        }

    } else {
        $msg = "Conta não encontrada!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>💖 Login 💖</h1>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="senha" placeholder="Senha" required>

        <button name="login">Entrar</button>

    </form>

    <p><?php echo $msg; ?></p>

    <p>Não possui conta? <a href="cadastro.php">Cadastrar</a></p>

</div>

</body>
</html>