
<?php

// 1. LIGAÇÃO À BASE DE DADOS
require_once __DIR__ . '/ligacao.php';

// 2. PREPARAR MENSAGENS
$mensagemSucesso = "";
$mensagemErro = "";

// 3. RECEBER A MENSAGEM DO FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nomeContacto'] ?? '');
    $email = trim($_POST['emailContacto'] ?? '');
    $assunto = trim($_POST['assuntoContacto'] ?? '');
    $mensagem = trim($_POST['mensagemContacto'] ?? '');

    // Verificar se todos os campos foram preenchidos
    if ($nome === '' || $email === '' || $assunto === '' || $mensagem === '') {

        $mensagemErro = "Preencha todos os campos.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $mensagemErro = "Introduza um email válido.";

    } else {

        try {

            // Guardar a mensagem na base de dados
            $sql = "INSERT INTO mensagens (nome, email, assunto, mensagem)
                    VALUES (:nome, :email, :assunto, :mensagem)";

            $consulta = $bd->prepare($sql);

            $consulta->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':assunto' => $assunto,
                ':mensagem' => $mensagem
            ]);

            $mensagemSucesso = "A sua mensagem foi enviada com sucesso! Obrigado pelo contacto.";

        } catch (Throwable $erro) {

            $mensagemErro = "Não foi possível enviar a mensagem. Tente novamente.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos | VIARENT</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="cabecalho">

        <div class="logo">
            <a href="index.php">
                <img src="Imagens/logotipo.png" alt="Logótipo VIARENT">
            </a>
        </div>

        <div class="acoes-menu">
            <button class="botao-menu" id="botaoMenu">☰</button>
        </div>

        <nav id="menuNavegacao">
            <a href="index.php">Início</a>
            <a href="viaturas.php">Viaturas</a>
            <a href="sobre.html">Sobre nós</a>
            <a href="contactos.php">Contactos</a>
        </nav>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main>

        <!-- APRESENTAÇÃO -->
        <section class="contactos-hero">

            <h1>Entre em <span>Contacto</span></h1>

            <p>
                Estamos aqui para ajudar.
                Entre em contacto connosco e esclareça as suas dúvidas.
            </p>

        </section>

        <!-- INFORMAÇÕES E FORMULÁRIO -->
        <section class="contactos-container">

            <!-- INFORMAÇÕES -->
            <div class="informacoes-contacto">

                <h2>Fale connosco</h2>

                <p>
                    Tem alguma questão ou precisa de ajuda?
                    Utilize os nossos contactos.
                </p>

                <div class="contacto-item">
                    <h3>Email</h3>
                    <p>contacto@viarent.pt</p>
                </div>

                <div class="contacto-item">
                    <h3>Telefone</h3>
                    <p>+351 900 000 000</p>
                </div>

                <div class="contacto-item">
                    <h3>Localização</h3>
                    <p>Coimbra, Portugal</p>
                </div>

            </div>

            <!-- FORMULÁRIO -->
            <div class="formulario-contacto">

                <h2>Envie-nos uma mensagem</h2>

                <!-- MENSAGEM DE SUCESSO -->
               <?php if ($mensagemSucesso): ?>
                <div class="mensagem-sucesso">
                  <strong>✓ Mensagem enviada!</strong>
                  <p>A sua mensagem foi enviada com sucesso. Obrigado pelo contacto!</p>
                </div>
               <?php endif; ?>
                <!-- MENSAGEM DE ERRO -->
                <?php if ($mensagemErro): ?>
                    <p><?= htmlspecialchars($mensagemErro) ?></p>
                <?php endif; ?>

                <form id="formContacto" method="POST" action="contactos.php">

                    <div class="grupo-campo">
                        <label for="nomeContacto">Nome completo</label>
                        <input type="text"
                               id="nomeContacto"
                               name="nomeContacto"
                               placeholder="O seu nome"
                               value="<?= htmlspecialchars($_POST['nomeContacto'] ?? '') ?>"
                               required>
                    </div>

                    <div class="grupo-campo">
                        <label for="emailContacto">Email</label>
                        <input type="email"
                               id="emailContacto"
                               name="emailContacto"
                               placeholder="O seu email"
                               value="<?= htmlspecialchars($_POST['emailContacto'] ?? '') ?>"
                               required>
                    </div>

                    <div class="grupo-campo">
                        <label for="assuntoContacto">Assunto</label>
                        <input type="text"
                               id="assuntoContacto"
                               name="assuntoContacto"
                               placeholder="Assunto da mensagem"
                               value="<?= htmlspecialchars($_POST['assuntoContacto'] ?? '') ?>"
                               required>
                    </div>

                    <div class="grupo-campo">
                        <label for="mensagemContacto">Mensagem</label>
                        <textarea id="mensagemContacto"
                                  name="mensagemContacto"
                                  placeholder="Escreva a sua mensagem..."
                                  rows="5"
                                  required><?= htmlspecialchars($_POST['mensagemContacto'] ?? '') ?></textarea>
                    </div>

                    <button type="submit">Enviar mensagem</button>

                </form>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>

        <p>© 2026 VIARENT. Todos os direitos reservados.</p>

    </footer>

    <script src="javascript/script.js"></script>

</body>
</html>
