

<?php

// 1. Ligar à base de dados
$bd = new PDO('sqlite:viarent.db');

// 2. Preparar o comando SQL
$sql = "INSERT INTO clientes (nome, email)
        VALUES (:nome, :email)";

// 3. Preparar a consulta
$consulta = $bd->prepare($sql);

// 4. Definir os dados do cliente
$consulta->execute([
    ':nome' => 'Edson Carvalho',
    ':email' => 'edson@email.com'
]);

echo "Cliente registado com sucesso!";

?>

