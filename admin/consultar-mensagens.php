
<?php

// Verificar se o administrador iniciou sessão
require_once __DIR__ . '/proteger.php';

// Ligar à base de dados
require_once __DIR__ . '/../ligacao.php';

// Consultar todas as mensagens
$sql = "SELECT * FROM mensagens ORDER BY id DESC";
$consulta = $bd->query($sql);
$mensagens = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Consultar Mensagens</title>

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

        <div class="acoes-menu">
            <button class="botao-menu" id="botaoMenu">☰</button>
        </div>

        <nav id="menuNavegacao">
            <a href="terminar-sessao.php?pagina=index.php">Início</a>
            <a href="terminar-sessao.php?pagina=viaturas.php">Viaturas</a>
            <a href="terminar-sessao.php?pagina=sobre.html">Sobre nós</a>
            <a href="terminar-sessao.php?pagina=contactos.php">Contactos</a>
        </nav>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="pagina-consultar-reservas">

        <section class="conteudo-consultar-reservas">

            <h1>Mensagens recebidas</h1>

            <a href="consultar-reservas.php">
                Consultar reservas
            </a>

            <br><br>

            <a href="terminar-sessao.php">
                Terminar sessão
            </a>

            <p class="descricao-reservas">
                Consulte todas as mensagens enviadas através do formulário de contacto da VIARENT.
            </p>

            <div class="total-reservas">
                Total de mensagens:
                <strong><?= count($mensagens) ?></strong>
            </div>

            <?php if (count($mensagens) > 0): ?>

                <div class="tabela-reservas">

                    <table>

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Assunto</th>
                                <th>Mensagem</th>
                                <th>Data de envio</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($mensagens as $mensagem): ?>

                                <tr>
                                    <td><?= htmlspecialchars($mensagem['id']) ?></td>
                                    <td><?= htmlspecialchars($mensagem['nome']) ?></td>
                                    <td><?= htmlspecialchars($mensagem['email']) ?></td>
                                    <td><?= htmlspecialchars($mensagem['assunto']) ?></td>
                                    <td><?= htmlspecialchars($mensagem['mensagem']) ?></td>
                                    <td><?= htmlspecialchars($mensagem['data_envio']) ?></td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="sem-reservas">
                    Ainda não existem mensagens recebidas.
                </p>

            <?php endif; ?>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>

        <a href="../sobre.html">Sobre a VIARENT</a>
        <a href="../contactos.php">Contactos</a>

        <p>© 2026 VIARENT - Todos os direitos reservados.</p>

    </footer>

    <!-- JAVASCRIPT -->
    <script src="../javascript/script.js"></script>

</body>
</html>
