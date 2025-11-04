<?php
require "conn.php";

$rm = $_GET["rm"];

$result = $conn->query("SELECT avatar FROM aluno where rm = $rm");

while ($linha = mysqli_fetch_array($result)) {
    $avatar  = $linha['avatar'];
}

unlink("$avatar");


mysqli_query($conn, "DELETE FROM aluno WHERE  rm = '$rm' ");


echo "<center>";
echo "<h1>Os dados do aluno de RM: $rm foram apagados!!!</h1>";
echo "</center>";

header("Refresh: 5; url=listar.php");