# VIARENT — A sua viagem começa aqui

## 1. Sobre o projeto

A **VIARENT** é um website fictício de aluguer de automóveis, desenvolvido no âmbito da unidade curricular de **Aplicações Web**, da Licenciatura em Informática de Gestão.

O objetivo do projeto é permitir aos utilizadores consultar viaturas disponíveis, conhecer as suas características e preços e efetuar pedidos de reserva de forma simples, rápida e intuitiva.

O website foi desenvolvido com o objetivo de proporcionar uma experiência de utilização simples, organizada e adaptada a diferentes dispositivos.

## 2. Elementos do grupo

| Número | Nome |
|---|---|
| 2020109831 | Edson de Carvalho |
| 2024152923 | Shelton Geraldo Jequicene Chambe |

## 3. Tecnologias utilizadas

- **HTML5** — estrutura das páginas.
- **CSS3** — apresentação visual e design responsivo.
- **JavaScript** — interatividade e funcionalidades do website.
- **PHP** — processamento de formulários e comunicação com a base de dados.
- **SQLite** — armazenamento de viaturas, clientes, reservas e mensagens.
- **Visual Studio Code** — ambiente de desenvolvimento.
- **GitHub** — gestão e armazenamento do código-fonte.

## 4. Estrutura do projeto

O repositório está organizado da seguinte forma:

```text
VIARENT/
│
├── admin/
│   ├── consultar-mensagens.php
│   ├── consultar-reservas.php
│   ├── login.php
│   ├── proteger.php
│   └── terminar-sessao.php
│
├── css/
│   └── style.css
│
├── Entregas pdf/
│
├── Esquemas/
│
├── Imagens/
│
├── javascript/
│   └── script.js
│
├── contactos.php
├── index.php
├── ligacao.php
├── reservas.php
├── sobre.html
├── viaturas.php
├── viarent.db
└── README.md
```

## 5. Funcionalidades do website

### Área pública

- Apresentação da empresa VIARENT.
- Consulta das viaturas disponíveis.
- Apresentação das características e preços das viaturas.
- Pesquisa e filtragem de viaturas.
- Ordenação das viaturas por preço.
- Formulário de reserva.
- Cálculo do preço total do aluguer.
- Verificação da disponibilidade das viaturas para as datas selecionadas.
- Formulário de contacto.
- Armazenamento das mensagens enviadas pelos utilizadores.
- Design responsivo para computadores e dispositivos móveis.

### Área de administração

- Acesso através de autenticação.
- Proteção das páginas administrativas.
- Consulta das reservas efetuadas.
- Consulta das mensagens recebidas.
- Encerramento da sessão do administrador.

## 6. Base de dados

O projeto utiliza uma base de dados SQLite, armazenada no ficheiro `viarent.db`.

A base de dados contém as seguintes tabelas:

- **viaturas** — guarda as informações dos automóveis.
- **clientes** — armazena os dados dos clientes.
- **reservas** — regista os pedidos de reserva.
- **mensagens** — guarda as mensagens enviadas através do formulário de contacto.

## 7. Como executar o projeto

Para executar o website localmente, é necessário ter o PHP instalado e a extensão PDO SQLite ativa.

1. Abrir a pasta do projeto no Visual Studio Code.
2. Abrir o terminal na pasta principal do projeto.
3. Executar o seguinte comando:

```bash
php -S localhost:8000
```

4. Abrir o navegador e aceder ao endereço:

```text
http://localhost:8000
```

Para aceder à área de administração, utilizar:

```text
http://localhost:8000/admin/login.php
```

## 8. Referências

Foram consultados os seguintes websites como referências para a organização das páginas, apresentação das viaturas e funcionalidades de reserva:

- Sixt
- Europcar
- Hertz
- Avis

## 9. Estado do projeto

O projeto encontra-se em desenvolvimento, tendo já sido implementadas as principais funcionalidades de consulta de viaturas, realização de reservas, contacto e administração.

Continuam a ser realizados testes e melhorias com o objetivo de aperfeiçoar o funcionamento, a organização e a apresentação do website.