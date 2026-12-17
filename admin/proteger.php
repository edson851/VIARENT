<?php

session_start();

// Verificar se o administrador iniciou sessão
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

?>