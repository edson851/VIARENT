
<?php

// Importa a ligação à base de dados.
require_once __DIR__ . '/ligacao.php';

// Verifica se a ligação à base de dados foi criada.
if (!isset($bd)) {
    die("Erro: a ligação à base de dados não foi criada.");
}

// Consulta todas as viaturas existentes.
$sql = "SELECT * FROM viaturas";

// Executa a consulta e guarda os resultados.
$viaturas = $bd->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Receber os dados da pesquisa da página inicial.
$local = $_GET['local'] ?? '';
$levantamento = $_GET['levantamento'] ?? '';
$devolucao = $_GET['devolucao'] ?? '';


// 3. ASSOCIAÇÃO DAS IMAGENS ÀS VIATURAS
// Cada nome de viatura está associado ao respetivo ficheiro de imagem.
$imagens = [
    'BMW Série 1' => 'bmw-serie1.jpg',
    'Mercedes Classe A' => 'mercedes-classe-a.jpg',
    'Audi A3' => 'audi-a3.jpg',
    'Volkswagen Golf' => 'volkswagen-golf.jpg',
    'Renault Clio' => 'renault-clio.jpg',
    'Peugeot 208' => 'peugeot-208.jpg',
    'Toyota Yaris' => 'toyota-yaris.jpg',
    'Fiat 500' => 'fiat-500.jpg',
    'Opel Corsa' => 'opel-corsa.jpg',
    'Seat Ibiza' => 'seat-ibiza.jpg',
    'BMW X1' => 'bmw-x1.jpg',
    'Mercedes GLA' => 'mercedes-gla.jpg',
    'Audi Q3' => 'audi-q3.jpg',
    'Volkswagen Tiguan' => 'volkswagen-tiguan.jpg',
    'Peugeot 3008' => 'peugeot-3008.jpg',
    'Nissan Qashqai' => 'nissan-qashqai.jpg',
    'Toyota RAV4' => 'toyota-rav4.jpg',
    'Hyundai Tucson' => 'hyundai-tucson.jpg',
    'Kia Sportage' => 'kia-sportage.jpg',
    'Dacia Duster' => 'dacia-duster.jpg',
    'Tesla Model 3' => 'tesla-model-3.jpg',
    'BMW Série 3' => 'bmw-serie-3.jpg',
    'Mercedes Classe C' => 'mercedes-classe-c.jpg',
    'Audi A4' => 'audi-a4.jpg',
    'Volkswagen Passat' => 'volkswagen-passat.jpg',
    'Porsche Cayenne' => 'porsche-cayenne.jpg',
    'BMW X5' => 'bmw-x5.jpg',
    'Mercedes GLE' => 'mercedes-gle.jpg',
    'Audi Q7' => 'audi-q7.jpg',
    'Range Rover Sport' => 'range-rover-sport.jpg'
];


?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Viaturas</title>

    <!-- Liga o ficheiro CSS responsável pelo aspeto visual da página. -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- 3. CABEÇALHO DO SITE -->
    <header class="cabecalho">

        <!-- Logótipo da VIARENT -->
        <div class="logo">
            <a href="index.html">
                <img src="Imagens/logotipo.png" alt="Logótipo VIARENT">
            </a>
        </div>

        <!-- Botão para abrir o menu em dispositivos móveis -->
        <div class="acoes-menu">
            <button class="botao-menu" id="botaoMenu">☰</button>
        </div>

        <!-- Menu principal de navegação -->
        <nav id="menuNavegacao">
            <a href="index.html">Início</a>
            <a href="viaturas.php">Viaturas</a>
            <a href="sobre.html">Sobre nós</a>
            <a href="contactos.php">Contactos</a>
        </nav>

    </header>


    <!-- 4. CONTEÚDO PRINCIPAL -->
    <main>

        <section class="catalogo-viaturas">

            <h2>As nossas viaturas</h2>

            <p>Encontre o automóvel ideal para a sua viagem.</p>


            <!-- 5. CAMPO DE PESQUISA -->
            <div class="pesquisa-catalogo">

                <!-- Permite pesquisar uma viatura pela marca ou modelo. -->
                <input
                    type="text"
                    id="pesquisaViatura"
                    placeholder="Pesquisar por marca ou modelo..."
                >

            </div>


            <!-- 6. ORDENAÇÃO DOS PREÇOS -->
            <div class="ordenacao">

                <label for="ordenarPreco">Ordenar por preço:</label>

                <select id="ordenarPreco">
                    <option value="normal">Ordenação normal</option>
                    <option value="menor">Preço mais baixo</option>
                    <option value="maior">Preço mais alto</option>
                </select>

            </div>


            <!-- 7. LISTA DE VIATURAS -->
            <div class="lista-viaturas">

                <?php foreach ($viaturas as $viatura): ?>

                    <!-- Cada cartão representa uma viatura da base de dados. -->
                    <div class="cartao">

                       
        <!-- Imagem correspondente à viatura -->
        <div class="imagem-viatura">

              <?php
              // Verifica se existe uma fotografia específica para esta viatura.
              // Se não existir, utiliza a imagem genérica.
              $imagem = $imagens[$viatura['nome']] ?? 'carro-principal.jpg';
              ?>

             <img
             src="Imagens/viaturas/<?= htmlspecialchars($imagem) ?>"
             alt="<?= htmlspecialchars($viatura['nome']) ?>"
             >

        </div>


                        <!-- Nome da viatura -->
                        <h3>
                            <?= htmlspecialchars($viatura['marca']) ?>
                            <?= htmlspecialchars($viatura['modelo']) ?>
                        </h3>

                        <!-- Preço diário do aluguer -->
                        <p>
                            <?= htmlspecialchars($viatura['preco']) ?> € / dia
                        </p>

                        <!-- Características da viatura -->
                        <div class="caracteristicas">

                            <span>
                                <?= htmlspecialchars($viatura['lugares']) ?> lugares
                            </span>

                            <span>
                                <?= htmlspecialchars($viatura['caixa']) ?>
                            </span>

                            <span>
                                <?= htmlspecialchars($viatura['combustivel']) ?>
                            </span>

                        </div>

                          <!-- Envia o ID da viatura, local de levantamento e devolução e s datas escolhida para a página de reservas. -->
                          <a href="reservas.php?id=<?= (int)$viatura['id'] ?>&local=<?= urlencode($local) 
                          ?>&levantamento=<?= urlencode($levantamento) ?>&devolucao=<?= urlencode($devolucao) ?>">
                          Reservar agora
                         </a>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </main>


    <!--  RODAPÉ -->
    <footer>
    <a href="sobre.html">Sobre a VIARENT</a>
    <a href="contactos.php">Contactos</a>
   <a href="admin/login.php">Gestão de Reservas</a>

    <p>© 2026 VIARENT - Todos os direitos reservados.</p>
</footer>


    <!-- Liga o JavaScript responsável pela pesquisa e ordenação. -->
    <script src="javascript/script.js"></script>

</body>
</html>
