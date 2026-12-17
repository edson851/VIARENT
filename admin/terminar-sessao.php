
<?php

session_start();

// Terminar a sessão do administrador
session_unset();
session_destroy();

// Definir as páginas permitidas
$paginas = [
    'index.php',
    'viaturas.php',
    'sobre.html',
    'contactos.php'
];

// Escolher a página de destino
$destino = $_GET['pagina'] ?? 'index.php';

// Verificar se a página é permitida
if (!in_array($destino, $paginas, true)) {
    $destino = 'index.php';
}

// Redirecionar para a página escolhida
header("Location: ../" . $destino);
exit;

?>
