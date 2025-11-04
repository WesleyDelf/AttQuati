<?php
session_start();              // Inicia o controle de sessão
$_SESSION = array();          // Limpa todas as variáveis da sessão

// Se usar cookies para sessão, desativa o cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();            // Destroi a sessão no servidor
header("Location: login.html"); // Redireciona para a página de login
exit;
