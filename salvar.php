<?php

require "conn.php";

$rm = $_POST['rm'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$sexo = $_POST['sexo'];
$avatar = $_FILES['avatar']['name'];
$pasta = "img/";

$ext = strtolower(pathinfo($avatar, PATHINFO_EXTENSION));
$avatarf = $rm . '.' . $ext;
$avatarbd = $pasta . $avatarf;

$select = "SELECT * FROM aluno";
$result = mysqli_query($conn, $select);
$comparar = mysqli_fetch_assoc($result);


if (mysqli_num_rows($result) > 0) {
    while ($aluno = mysqli_fetch_assoc($result)) {
        if ($aluno['rm'] == $rm) {
            die("RM já cadastrado!");
            echo"oi";
        }
        if ($aluno['email'] == $email) {
            die("Email já cadastrado!");
            echo"oi";
        }
    }
    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $pasta . $avatarf)) {
    } else {
        $result_message = "Não foi possível concluir o upload da imagem.";
    }

    $conn->query("INSERT INTO aluno (id, rm, nome, email, senha, avatar, sexo) VALUES (NULL, '$rm', '$nome', '$email', '$senha', '$avatarbd', '$sexo')");

    echo "Dados inseridos com sucesso!<br>";
}
