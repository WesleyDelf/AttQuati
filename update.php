<?php

require "conn.php";

$rm = $_POST['rm'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

echo "<center>";
echo "<h1>Atualizados os dados do aluno de RM: $rm</h1>";
echo "<img src='up.gif' alt='atualizando' width='200px'/>";
echo "</center>";

$update = "UPDATE aluno SET nome = '$nome', senha = '$senha', email ='$email' WHERE rm = $rm";
$result = mysqli_query($conn, $update);

header("Refresh: 5; url=listar.php");