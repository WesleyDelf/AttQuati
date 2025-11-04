<?php
 if (move_uploaded_file($_FILES['avatar']['tmp_name'], $pasta . $avatarf)) {
    } else {
        $result_message = "Não foi possível concluir o upload da imagem.";
    }
    $conn->query("INSERT INTO aluno (rm, nome, email, senha, avatar, sexo) VALUES ('$rm', '$nome', '$email', '$senha', '$avatarbd', '$sexo')");
    echo "Dados inseridos com sucesso!<br>";

1º Receber os dados
2º Buscar no banco os dados
3º Comparar os dados recebidos com os dados do banco
4º Se não existir, inserir os dados no banco