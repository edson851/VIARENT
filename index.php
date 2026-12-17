<?php

require_once __DIR__ . '/ligacao.php';

// Ir buscar as três viaturas em destaque.
$sql = "SELECT * FROM viaturas
        WHERE (marca = 'BMW' AND modelo = 'Série 1')
        OR (marca = 'Peugeot' AND modelo = '3008')
        OR (marca = 'Renault' AND modelo = 'Clio')";

$viaturas = $bd->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Associar cada viatura à sua imagem.
$imagens = [
    'BMW Série 1' => 'bmw-serie1.jpg',
    'Peugeot 3008' => 'peugeot-3008.jpg',
    'Renault Clio' => 'renault-clio.jpg'
];

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Aluguer de Automóveis</title>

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
       
<section class="inicio">

    <div class="conteudo-inicio">

        <h2>
            Aluguer de Viaturas
            <br>
            Simples, <span>Rápido e Seguro</span>
        </h2>

        <p>
            A sua mobilidade, com conforto,
            qualidade e os melhores preços.
        </p>

       

<form class="pesquisa-viaturas" id="formPesquisa">

    <input
        type="text"
        id="localLevantamento"
        placeholder="Local de levantamento"
        required
    >

    <div class="campo-pesquisa">
        <label for="dataLevantamento">
            Data de levantamento
        </label>

        <input
            type="date"
            id="dataLevantamento"
            required
        >
    </div>

    <div class="campo-pesquisa">
        <label for="dataDevolucao">
            Data de entrega
        </label>

        <input
            type="date"
            id="dataDevolucao"
            required
        >
    </div>

    <button type="submit">Pesquisar</button>

</form>



    </div>

     <!-- IMAGEM PRINCIPAL DO AUTOMÓVEL -->

    <div class="imagem-principal">

        <img src="./Imagens/viaturas/carro-principal.jpg"
             alt="Automóvel azul VIARENT">

    </div>

</section>



        <!-- VIATURAS EM DESTAQUE -->

<section class="destaques">

    <h2>Viaturas em destaque</h2>

    <div class="lista-viaturas">

        <?php foreach ($viaturas as $viatura): ?>

            <?php
            $nome = $viatura['marca'] . ' ' . $viatura['modelo'];
            $imagem = $imagens[$nome] ?? 'carro-principal.jpg';
            ?>

            <div class="cartao">

                <div class="imagem-viatura">
                    <img
                        src="Imagens/viaturas/<?= htmlspecialchars($imagem) ?>"
                        alt="<?= htmlspecialchars($nome) ?>"
                    >
                </div>

                <h3><?= htmlspecialchars($nome) ?></h3>

                <p><?= htmlspecialchars((string)$viatura['preco']) ?> € / dia</p>

                <div class="caracteristicas">
                    <span><?= htmlspecialchars((string)$viatura['lugares']) ?> lugares</span>
                    <span><?= htmlspecialchars($viatura['caixa']) ?></span>
                    <span><?= htmlspecialchars($viatura['combustivel']) ?></span>
                </div>

                <a href="reservas.php?id=<?= (int)$viatura['id'] ?>">
                    Reservar agora
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</section>
        



    </main>


   <footer>
    <a href="sobre.html">Sobre a VIARENT</a>
    <a href="contactos.php">Contactos</a>
   <a href="admin/login.php">Gestão de Reservas</a>

    <p>© 2026 VIARENT - Todos os direitos reservados.</p>
</footer>

        <script src="javascript/script.js"></script>


</body>

</html>
