
<?php

// Verificar se o administrador iniciou sessão
require_once __DIR__ . '/proteger.php';

// Ligar à base de dados
require_once __DIR__ . '/../ligacao.php';

// Consultar todas as reservas
$sql = "SELECT * FROM reservas ORDER BY id DESC";
$consulta = $bd->query($sql);
$reservas = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Consultar Reservas</title>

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

            <h1>Reservas efetuadas</h1>

            <a href="consultar-mensagens.php">
                Consultar mensagens recebidas
            </a>

            <br><br>

            <a href="terminar-sessao.php">
                Terminar sessão
            </a>

            <p class="descricao-reservas">
                Consulte todas as reservas registadas na VIARENT.
            </p>

            <div class="total-reservas">
                Total de reservas:
                <strong><?= count($reservas) ?></strong>
            </div>

            <?php if (count($reservas) > 0): ?>

                <div class="tabela-reservas">

                    <table>

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Viatura</th>
                                <th>Levantamento</th>
                                <th>Devolução</th>
                                <th>Local</th>
                                <th>Preço Total</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($reservas as $reserva): ?>

                                <tr>
                                    <td><?= htmlspecialchars($reserva['id']) ?></td>
                                    <td><?= htmlspecialchars($reserva['nome']) ?></td>
                                    <td><?= htmlspecialchars($reserva['email']) ?></td>
                                    <td><?= htmlspecialchars($reserva['telefone']) ?></td>
                                    <td><?= htmlspecialchars($reserva['viatura_id']) ?></td>
                                    <td><?= htmlspecialchars($reserva['data_levantamento']) ?></td>
                                    <td><?= htmlspecialchars($reserva['data_devolucao']) ?></td>
                                    <td><?= htmlspecialchars($reserva['local_levantamento']) ?></td>

                                    <td class="preco-reserva">
                                        <?= number_format((float)$reserva['preco_total'], 2, ',', '.') ?> €
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="sem-reservas">
                    Ainda não existem reservas registadas.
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
