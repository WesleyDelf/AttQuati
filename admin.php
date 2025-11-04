<?php

if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['nome']) and $_SESSION['tipo'] != 1) {
    echo "<center>";
    echo "<h1>Favor efetuar o login para acessar</h1>";
    echo "<img src='erro-login.gif' alt='atualizando' width='200px'/>";
    echo "</center>";
    header("Refresh: 5; url=login.html");
    
    exit;
}
echo "<center><h1>Bem vindo Administrador: " . $_SESSION['nome'] . "</h1><center>";

echo "<a href='sair.php'>Sair</a>";
