<?php
require_once "../php/conexao.php";
require_once "../php/categoria.php";

// 🔹 Buscar categorias
$categorias = Categoria::listarTodas();

// 🔹 Processar envio do formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $localizacao = $_POST['localizacao'];
    $categoria = $_POST['categoria'];

    try {
        $con = Conexao::getConexao();
        $sql = "INSERT INTO cad_livros (titulo, autor, preco, id_categoria, disponivel)
                VALUES (:titulo, :autor, :preco, :categoria, TRUE)";
        $stmt = $con->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':autor', $autor);
        $stmt->bindParam(':preco', $preco);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->execute();

        echo "<script>alert('Livro cadastrado com sucesso!'); window.location.href='../html/biblio.html';</script>";
        exit;
    } catch (PDOException $e) {
        echo "Erro ao cadastrar livro: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar novo livro</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/global.js"></script>
</head>
<body class="fundoAzul">
    <aside>
        <button id="opennavBar">
            <i class="fa-solid fa-angles-left" id="abrirMenu"></i>
            <i class="fa-solid fa-angles-right" id="fecharMenu" style="display: none;"></i>
        </button>
        <nav id="navBar">
            <div class="infosUser-menu flexRow">
                <i class="fa-regular fa-user"></i>
                <div class="flexColumn">
                    <p class="bolder">Nome do funcionário</p>
                    <p>Cargo do funcionário</p>
                </div>
            </div>
            <ul class="navBar-list">
                <li>
                    <a href="../html/inicio.html" class="navBar-itemList">
                        <i class="fa-solid fa-house"></i>
                        <p>Início</p>
                    </a>
                </li>
                <li>
                    <a href="../html/emprestimos.html" class="navBar-itemList">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <p>Empréstimos</p>
                    </a>
                </li>
                <li>
                    <a href="../html/biblio.html" class="navBar-itemList">
                        <i class="fa-solid fa-book"></i>
                        <p>Acervo</p>
                    </a>
                </li>
            </ul>
            <a class="logout flexRow" type="button" href="login.html">
                <i class="fa-solid fa-right-from-bracket"></i>
                <p>Logout</p>
            </a>
        </nav>
    </aside>
    <main id="content">
        <div class="item-book flexColumn">
            <div class="flexColumn">
                <h1>Novo livro</h1>
                <hr>

                <!-- 🔹 FORMULÁRIO PHP INTEGRADO -->
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="flexColumn">
                    <label for="titulo">Título do livro</label>
                    <input type="text" id="titulo" name="titulo" class="input welcome" required>

                    <label for="autor">Autor</label>
                    <input type="text" id="autor" name="autor" class="input welcome" required>

                    <label for="preco">Preço</label>
                    <input type="number" step="0.01" id="preco" name="preco" class="input welcome" required>

                    <label for="quantidade">Quantidade</label>
                    <input type="number" id="quantidade" name="quantidade" class="input welcome" required>

                    <label for="localizacao">Localização</label>
                    <input type="text" id="localizacao" name="localizacao" class="input welcome" required>

                    <label for="categoria">Categoria</label>
                    <select id="categoria" name="categoria" class="input welcome" required>
                        <option value="">Selecione uma categoria</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= htmlspecialchars($c->getId(), ENT_QUOTES, 'UTF-8'); ?>">
                                <?= htmlspecialchars($c->getNome(), ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <br>
                    <button type="submit" class="btn login">Registrar livro</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
