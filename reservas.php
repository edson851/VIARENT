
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

            // Calcular o preço total
            $dias = $inicio->diff($fim)->days;
            $precoTotal = $dias * (float)$viatura['preco'];

            // Inserir a reserva na base de dados
            $sql = "INSERT INTO reservas
                (nome, email, telefone, viatura_id,
                 data_levantamento, data_devolucao,
                 local_levantamento, preco_total)
                VALUES
                (:nome, :email, :telefone, :viatura_id,
                 :levantamento, :devolucao, :local, :preco)";

            $consulta = $bd->prepare($sql);

            $consulta->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':telefone' => $telefone,
                ':viatura_id' => $id,
                ':levantamento' => $levantamento,
                ':devolucao' => $devolucao,
                ':local' => $local,
                ':preco' => $precoTotal
            ]);

            $mensagemSucesso = "Reserva registada com sucesso! Total: " .
                number_format($precoTotal, 2, ',', '.') . " €";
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
            <a href="contactos.html">Contactos</a>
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

                <!-- NOME -->
                <div class="grupo-campo">

                    <label for="nome">Nome completo</label>

                    <input type="text"
                           id="nome"
                           name="nome"
                           placeholder="Introduza o seu nome"
                           value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                           required>

                </div>

                <!-- EMAIL -->
                <div class="grupo-campo">

                    <label for="email">Email</label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Introduza o seu email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required>

                </div>

                <!-- TELEFONE -->
                <div class="grupo-campo">

                    <label for="telefone">Telefone</label>

                    <input type="tel"
                           id="telefone"
                           name="telefone"
                           placeholder="Introduza o seu telefone"
                           value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>"
                           required>

                </div>

                <!-- VIATURA -->
                <div class="grupo-campo">

                    <label for="viatura">Viatura selecionada</label>

                    <select id="viatura" required>

                        <option value="<?= htmlspecialchars((string)$viatura['preco']) ?>" selected>
                            <?= htmlspecialchars($viatura['marca'] . ' ' . $viatura['modelo']) ?>
                            - <?= htmlspecialchars((string)$viatura['preco']) ?> €/dia
                        </option>

                    </select>

                </div>

                <!-- DATA DE LEVANTAMENTO -->
                <div class="grupo-campo">

                    <label for="dataLevantamento">Data de levantamento</label>

                    <input type="date"
                           id="dataLevantamento"
                           name="dataLevantamento"
                           value="<?= htmlspecialchars($_POST['dataLevantamento'] ?? '') ?>"
                           required>

                </div>

                <!-- DATA DE DEVOLUÇÃO -->
                <div class="grupo-campo">

                    <label for="dataDevolucao">Data de devolução</label>

                    <input type="date"
                           id="dataDevolucao"
                           name="dataDevolucao"
                           value="<?= htmlspecialchars($_POST['dataDevolucao'] ?? '') ?>"
                           required>

                </div>

                <!-- LOCAL DE LEVANTAMENTO -->
                <div class="grupo-campo">

                    <label for="localReserva">Local de levantamento</label>

                    <input type="text"
                           id="localReserva"
                           name="localReserva"
                           placeholder="Introduza o local de levantamento"
                           value="<?= htmlspecialchars($_POST['localReserva'] ?? '') ?>"
                           required>

                </div>

                <!-- PREÇO TOTAL -->
                <div class="resultado-preco">

                    <h3>Preço total do aluguer</h3>

                    <p id="precoTotal">0,00 €</p>

                </div>

                <!-- BOTÃO -->
                <button type="submit">Confirmar reserva</button>

            </form>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>

        <a href="sobre.html">Sobre a VIARENT</a>
        <a href="contactos.html">Contactos</a>

        <p>© 2026 VIARENT - Todos os direitos reservados.</p>

    </footer>

    <script src="javascript/script.js"></script>

</body>
</html>


