<?php
session_start();
require "conn.php";

$login = $_POST['login'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM aluno WHERE (rm = '$login' OR email= '$login') AND senha = '$senha' ";
$result = mysqli_query($conn, $sql);
while ($aluno = mysqli_fetch_assoc($result)) {
    $tipo = $aluno['tipo'];
    $nome = $aluno['nome'];
}

$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $_SESSION['nome'] = $nome;
    $_SESSION['tipo'] = $tipo;

    if ($tipo == 1) {
        echo "<center>";
        echo "<h1>Entrada Permitida Capitão: $nome</h1>";
        echo "<img src='login.gif' alt='atualizando' width='200px'/>";
        echo "</center>";
        header("Refresh: 3; url=admin.php");
    } else {
        header("Location: aluno.php");
        echo "Login realizado com sucesso! Aluno";
    }
} else {
    echo "Login ou senha incorretos!";
}
