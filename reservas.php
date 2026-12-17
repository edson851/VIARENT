
<?php

// 1. LIGAÇÃO À BASE DE DADOS
require_once __DIR__ . '/ligacao.php';

// 2. RECEBER O ID DA VIATURA
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Não foi selecionada nenhuma viatura.");
}

// 3. CONSULTAR A VIATURA
$sql = "SELECT * FROM viaturas WHERE id = :id";
$consulta = $bd->prepare($sql);
$consulta->execute([':id' => $id]);

$viatura = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$viatura) {
    die("A viatura selecionada não foi encontrada.");
}

// 4. PREPARAR MENSAGENS
$mensagemSucesso = "";
$mensagemErro = "";

// 5. GUARDAR A RESERVA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receber os dados do formulário
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $levantamento = $_POST['dataLevantamento'] ?? '';
    $devolucao = $_POST['dataDevolucao'] ?? '';
    $local = trim($_POST['localReserva'] ?? '');

    // Verificar se todos os campos foram preenchidos
    if (
        $nome === '' || $email === '' || $telefone === '' ||
        $levantamento === '' || $devolucao === '' || $local === ''
    ) {
        $mensagemErro = "Preencha todos os campos.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $mensagemErro = "Introduza um email válido.";

    } else {

        // Validar as datas
        $inicio = DateTime::createFromFormat('!Y-m-d', $levantamento);
        $fim = DateTime::createFromFormat('!Y-m-d', $devolucao);

        $hoje = new DateTime('today');

        if (
            !$inicio || !$fim ||
            $inicio->format('Y-m-d') !== $levantamento ||
            $fim->format('Y-m-d') !== $devolucao ||
            $inicio < $hoje ||
            $fim <= $inicio
        ) {
            $mensagemErro = "Verifique as datas. A devolução deve ser posterior ao levantamento.";

        } else {

            try {

                // Iniciar uma transação
                $bd->beginTransaction();

                // Verificar se a viatura já está reservada nessas datas
                $sql = "SELECT COUNT(*) FROM reservas
                        WHERE viatura_id = :viatura_id
                        AND data_levantamento < :devolucao
                        AND data_devolucao > :levantamento";

                $consulta = $bd->prepare($sql);

                $consulta->execute([
                    ':viatura_id' => $id,
                    ':levantamento' => $levantamento,
                    ':devolucao' => $devolucao
                ]);

                $reservasExistentes = $consulta->fetchColumn();

                // Se existir uma reserva nas mesmas datas
                if ($reservasExistentes > 0) {

                    $bd->rollBack();

                    $mensagemErro = "Esta viatura já está reservada para as datas selecionadas.";

                } else {

                    // Procurar o cliente pelo email
                    $sql = "SELECT id FROM clientes
                            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
                            ORDER BY id DESC
                            LIMIT 1";

                    $consulta = $bd->prepare($sql);
                    $consulta->execute([':email' => $email]);

                    $cliente = $consulta->fetch(PDO::FETCH_ASSOC);

                    // Se o cliente não existir, registá-lo
                    if ($cliente) {

                        $clienteId = $cliente['id'];

                    } else {

                        $sql = "INSERT INTO clientes (nome, email, telefone)
                                VALUES (:nome, :email, :telefone)";

                        $consulta = $bd->prepare($sql);

                        $consulta->execute([
                            ':nome' => $nome,
                            ':email' => $email,
                            ':telefone' => $telefone
                        ]);

                        $clienteId = $bd->lastInsertId();
                    }

                    // Calcular o preço total
                    $dias = $inicio->diff($fim)->days;
                    $precoTotal = $dias * (float)$viatura['preco'];

                    // Inserir a reserva
                    $sql = "INSERT INTO reservas
                        (nome, email, telefone, cliente_id, viatura_id,
                         data_levantamento, data_devolucao,
                         local_levantamento, preco_total)
                        VALUES
                        (:nome, :email, :telefone, :cliente_id, :viatura_id,
                         :levantamento, :devolucao, :local, :preco)";

                    $consulta = $bd->prepare($sql);

                    $consulta->execute([
                        ':nome' => $nome,
                        ':email' => $email,
                        ':telefone' => $telefone,
                        ':cliente_id' => $clienteId,
                        ':viatura_id' => $id,
                        ':levantamento' => $levantamento,
                        ':devolucao' => $devolucao,
                        ':local' => $local,
                        ':preco' => $precoTotal
                    ]);

                    // Confirmar as operações
                    $bd->commit();

                    $mensagemSucesso = "Reserva registada com sucesso! Total: " .
                        number_format($precoTotal, 2, ',', '.') . " €";
                }

            } catch (Throwable $erro) {

                // Cancelar as operações se ocorrer algum erro
                if ($bd->inTransaction()) {
                    $bd->rollBack();
                }

                $mensagemErro = "Não foi possível registar a reserva. Tente novamente.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Reservas</title>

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

    <!-- FORMULÁRIO DE RESERVA -->
    <main>

        <section class="secao-reservas">

            <h2>Faça a sua reserva</h2>

            <p>Escolha a sua viatura e prepare a sua viagem.</p>

            <!-- MENSAGENS -->
            <?php if ($mensagemSucesso): ?>
                <p><?= htmlspecialchars($mensagemSucesso) ?></p>
            <?php endif; ?>

            <?php if ($mensagemErro): ?>
                <p><?= htmlspecialchars($mensagemErro) ?></p>
            <?php endif; ?>

            <!-- FORMULÁRIO -->
            <form id="formReserva" method="POST"
                  action="reservas.php?id=<?= (int)$viatura['id'] ?>">

                <div class="grupo-campo">
                    <label for="nome">Nome completo</label>
                    <input type="text"
                           id="nome"
                           name="nome"
                           placeholder="Introduza o seu nome"
                           value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                           required>
                </div>

                <div class="grupo-campo">
                    <label for="email">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Introduza o seu email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required>
                </div>

                <div class="grupo-campo">
                    <label for="telefone">Telefone</label>
                    <input type="tel"
                           id="telefone"
                           name="telefone"
                           placeholder="Introduza o seu telefone"
                           value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>"
                           required>
                </div>

                <div class="grupo-campo">
                    <label for="viatura">Viatura selecionada</label>
                    <select id="viatura" required>
                        <option value="<?= htmlspecialchars((string)$viatura['preco']) ?>" selected>
                            <?= htmlspecialchars($viatura['marca'] . ' ' . $viatura['modelo']) ?>
                            - <?= htmlspecialchars((string)$viatura['preco']) ?> €/dia
                        </option>
                    </select>
                </div>

                <div class="grupo-campo">
                    <label for="dataLevantamento">Data de levantamento</label>
                    <input type="date"
                           id="dataLevantamento"
                           name="dataLevantamento"
                           value="<?= htmlspecialchars($_POST['dataLevantamento'] ?? '') ?>"
                           required>
                </div>

                <div class="grupo-campo">
                    <label for="dataDevolucao">Data de devolução</label>
                    <input type="date"
                           id="dataDevolucao"
                           name="dataDevolucao"
                           value="<?= htmlspecialchars($_POST['dataDevolucao'] ?? '') ?>"
                           required>
                </div>

                <div class="grupo-campo">
                    <label for="localReserva">Local de levantamento</label>
                    <input type="text"
                           id="localReserva"
                           name="localReserva"
                           placeholder="Introduza o local de levantamento"
                           value="<?= htmlspecialchars($_POST['localReserva'] ?? '') ?>"
                           required>
                </div>

                <div class="resultado-preco">
                    <h3>Preço total do aluguer</h3>
                    <p id="precoTotal">0,00 €</p>
                </div>

                <button type="submit">Confirmar reserva</button>

            </form>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>
        <a href="sobre.html">Sobre a VIARENT</a>
        <a href="contactos.html">Contactos</a>
        <a href="consultar-reservas.php">Gestão de Reservas</a>

        <p>© 2026 VIARENT - Todos os direitos reservados.</p>
    </footer>

    <script src="javascript/script.js"></script>

</body>
</html>
