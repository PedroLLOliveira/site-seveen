<?php
session_start();

// Verifica se a sessão 'admin_logado' não existe ou não é 'true'
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    // Se não estiver logado, destrói qualquer sessão e redireciona para o login
    session_destroy();
    header("Location: login.php");
    exit;
}
?>