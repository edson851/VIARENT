
<?php

// Iniciar sessão
session_start();

// Dados de acesso do administrador
$utilizadorCorreto = "admin";
$passwordCorreta = "Viarent2026";

$mensagemErro = "";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $utilizador = $_POST["utilizador"] ?? "";
    $password = $_POST["password"] ?? "";

    // Confirmar os dados de acesso
    if ($utilizador === $utilizadorCorreto && $password === $passwordCorreta) {

        // Guardar a sessão do administrador
        $_SESSION["admin"] = true;

        // Ir para a página de reservas
        header("Location: consultar-reservas.php");
        exit;

    } else {

        $mensagemErro = "Utilizador ou palavra-passe incorretos.";

    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Administração</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="cabecalho">

        <div class="logo">
            <a href="../index.php">
                <img src="../Imagens/logotipo.png" alt="Logótipo VIARENT">
            </a>
        </div>

        <nav>
            <a href="../index.php">Início</a>
            <a href="../viaturas.php">Viaturas</a>
            <a href="../sobre.html">Sobre nós</a>
            <a href="../contactos.php">Contactos</a>
        </nav>

    </header>

    <!-- FORMULÁRIO DE LOGIN -->
   
<main class="pagina-login">

    <section class="caixa-login">

        <h1>Área de Administração</h1>

        <p>Introduza os seus dados para aceder à administração da VIARENT.</p>

        <?php if ($mensagemErro !== ""): ?>

            <p class="erro-login">
                <?= htmlspecialchars($mensagemErro) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <label for="utilizador">Utilizador:</label>
            <input type="text" id="utilizador" name="utilizador" required>

            <label for="password">Palavra-passe:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Entrar</button>

        </form>

        <a href="../index.php" class="voltar-inicio">
            Voltar ao início
        </a>

    </section>

</main>


    <!-- RODAPÉ -->
    <footer>
        <p>© 2026 VIARENT - Todos os direitos reservados.</p>
    </footer>

</body>
</html>
