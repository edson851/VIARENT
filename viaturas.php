<?php
require __DIR__ . '/bd/ligacao.php';

$sql = 'SELECT * FROM viaturas';
$viaturas = $bd->query($sql)->fetchAll();



?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VIARENT - Viaturas</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- CABEÇALHO -->
<header class="cabecalho">

    <div class="logo">
        <a href="index.html">
            <img src="Imagens/logotipo.png" alt="Logótipo VIARENT">
        </a>
    </div>

    <div class="acoes-menu">
        <button class="botao-menu" id="botaoMenu">☰</button>
        <a href="login.html" class="botao-entrar">Login</a>
    </div>

    <nav id="menuNavegacao">
        <a href="index.html">Início</a>
        <a href="viaturas.html">Viaturas</a>
        <a href="reservas.html">Reservas</a>
        <a href="sobre.html">Sobre nós</a>
        <a href="contactos.html">Contactos</a>
    </nav>

</header>

    <!-- CONTEÚDO PRINCIPAL -->

    <main>

        <section class="catalogo-viaturas">

            <h2>As nossas viaturas</h2>

            <p>Encontre o automóvel ideal para a sua viagem.</p>

             <!-- PESQUISA DE VIATURAS -->

<div class="pesquisa-catalogo">

    <input
        type="text"
        id="pesquisaViatura"
        placeholder="Pesquisar por marca ou modelo..."
    >

</div>



    <div class="categorias">

    <button class="categoria ativa" data-filtro="todos">Todas</button>

    <button class="categoria" data-filtro="economicos">Económicos</button>

    <button class="categoria" data-filtro="suv">SUV</button>

    <button class="categoria" data-filtro="sedan">Sedan</button>

</div>
<!-- ORDENAÇÃO POR PREÇO -->

<div class="ordenacao">

    <label for="ordenarPreco">Ordenar por preço:</label>

    <select id="ordenarPreco">
        <option value="normal">Ordenação normal</option>
        <option value="menor">Preço mais baixo</option>
        <option value="maior">Preço mais alto</option>
    </select>

</div>

  
<div class="lista-viaturas">

    
<?php  foreach ($viaturas as $viatura): ?>
<div class="cartao" data-categoria="economicos">

    <div class="imagem-viatura">
        <img src="Imagens/viaturas/bmw-serie1.jpg"
             alt="BMW Série 1">
    </div>

    <h3><?= $viatura['Marca'] ?> <?= $viaturas ['modelo'] ?></h3>

    <p><? $viatura ['preco'] ?> €/ dia</p>

   
    <div class="caracteristicas">
        <span>5 lugares</span>
        <span>Manual</span>
        <span>Diesel</span>
    </div>

    <a href="reservas.html?viatura=45">Reservar agora</a>
</div>
<?php  endforeach?>

    <!-- RODAPÉ -->

    <footer>
        <a href="sobre.html">Sobre a VIARENT</a>
        <a href="contactos.html">Contactos</a>

        <p>© 2026 VIARENT - Todos os direitos reservados.</p>
    </footer>

    <script src="javascript/script.js"></script>

</body>
</html>
