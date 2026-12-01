<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $apelido = $_POST["apelido"];
    $pais = $_POST["pais"];
    $idade = intval($_POST["idade"]);
    $altura = floatval($_POST["altura"]);
    $peso = floatval($_POST["peso"]);
    $categoria = $_POST["categoria"];
    $vitorias = intval($_POST["vitorias"]);
    $derrotas = intval($_POST["derrotas"]);
    $empates = intval($_POST["empates"]);
    $campeao = isset($_POST["campeao"]) ? 1 : 0;

    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = 'uploads/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }

    $sql = "INSERT INTO lutadores 
            (nome, apelido, pais, idade, altura, peso, categoria, vitorias, derrotas, empates, campeao, foto)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssiddsiiiis", $nome, $apelido, $pais, $idade, $altura, $peso, $categoria, $vitorias, $derrotas, $empates, $campeao, $foto);
    $stmt->execute();
    $stmt->close();

    // Redirecione para index.php com parâmetro de sucesso (mudei para index.php)
    header("Location: index.php?sucesso=cadastro");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Cadastrar Lutador</title>
</head>
<body>

<header>
    <h1>UFC - Cadastrar Lutador</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Cadastrar Lutador</h2>
        <form method="POST" enctype="multipart/form-data" class="compact-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="apelido">Apelido:</label>
                <input type="text" id="apelido" name="apelido" required>
            </div>
            <div class="form-group">
                <label for="pais">País:</label>
                <input type="text" id="pais" name="pais" required>
            </div>
            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade">
            </div>
            <div class="form-group">
                <label for="altura">Altura:</label>
                <input type="number" step="0.01" id="altura" name="altura">
            </div>
            <div class="form-group">
                <label for="peso">Peso:</label>
                <input type="number" step="0.1" id="peso" name="peso">
            </div>
            <div class="form-group">
                <label for="categoria">Categoria:</label>
                <select id="categoria" name="categoria">
                    <option value="Peso Mosca">Peso Mosca</option>
                    <option value="Peso Galo">Peso Galo</option>
                    <option value="Peso Pena">Peso Pena</option>
                    <option value="Peso Leve">Peso Leve</option>
                    <option value="Peso Meio-Médio">Peso Meio-Médio</option>
                    <option value="Peso Médio">Peso Médio</option>
                    <option value="Peso Meio-Pesado">Peso Meio-Pesado</option>
                    <option value="Peso Pesado">Peso Pesado</option>
                </select>
            </div>
            <div class="form-group">
                <label for="vitorias">Vitórias:</label>
                <input type="number" id="vitorias" name="vitorias">
            </div>
            <div class="form-group">
                <label for="derrotas">Derrotas:</label>
                <input type="number" id="derrotas" name="derrotas">
            </div>
            <div class="form-group">
                <label for="empates">Empates:</label>
                <input type="number" id="empates" name="empates">
            </div>
            <div class="form-group checkbox-group">
                <input type="checkbox" id="campeao" name="campeao">
                <label for="campeao">Campeão</label>
            </div>
            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto">
            </div>
            <input type="submit" value="Cadastrar">
            <a href="index.php" class="back-button">Voltar ao início</a> <!-- Mudei para index.php -->
        </form>
    </div>
</div>

<footer>
    <p>Projeto por João Lima |
        <a href="https://instagram.com/limajv16">Instagram</a>
    </p>
</footer>

<script>
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
    }
    if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
    }
</script>

</body>
</html>