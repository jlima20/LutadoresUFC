<?php
include("conexao.php");

// Verifica se veio o ID do lutador
if (!isset($_GET['id'])) {
    echo "ID do lutador não especificado.";
    exit;
}

$id = intval($_GET['id']);

// Primeiro, busca os dados do lutador para preencher o formulário
$sql = "SELECT * FROM lutadores WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Lutador não encontrado.";
    exit;
}

$lutador = $result->fetch_assoc();
$stmt->close();

// Se o formulário foi enviado, atualiza o lutador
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

    $foto = $lutador['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = 'uploads/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }

    $sql = "UPDATE lutadores SET 
            nome=?, apelido=?, pais=?, idade=?, altura=?, peso=?, categoria=?,
            vitorias=?, derrotas=?, empates=?, campeao=?, foto=? 
            WHERE id=?";
    
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "sssiddsiiiisi", 
        $nome, $apelido, $pais, $idade, $altura, $peso, $categoria,
        $vitorias, $derrotas, $empates, $campeao, $foto, $id
    );
    $stmt->execute();
    $stmt->close();

    // Ajuste no redirecionamento: Adicione ?sucesso=edicao na URL de volta
    if (isset($_GET['from']) && $_GET['from'] == 'busca' && isset($_GET['busca'])) {
        $redirect = 'busca.php?busca=' . urlencode($_GET['busca']) . '&sucesso=edicao';
    } else {
        $redirect = 'consulta.php?sucesso=edicao';
    }
    header("Location: $redirect");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Editar Lutador</title>
</head>
<body>

<header>
    <h1>UFC - Editar Lutador</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Editar Lutador</h2>
        <form method="POST" enctype="multipart/form-data" class="compact-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= $lutador['nome'] ?>" required>
            </div>
            <div class="form-group">
                <label for="apelido">Apelido:</label>
                <input type="text" id="apelido" name="apelido" value="<?= $lutador['apelido'] ?>" required>
            </div>
            <div class="form-group">
                <label for="pais">País:</label>
                <input type="text" id="pais" name="pais" value="<?= $lutador['pais'] ?>" required>
            </div>
            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" value="<?= $lutador['idade'] ?>">
            </div>
            <div class="form-group">
                <label for="altura">Altura:</label>
                <input type="number" step="0.01" id="altura" name="altura" value="<?= $lutador['altura'] ?>">
            </div>
            <div class="form-group">
                <label for="peso">Peso:</label>
                <input type="number" step="0.1" id="peso" name="peso" value="<?= $lutador['peso'] ?>">
            </div>
            <div class="form-group">
                <label for="categoria">Categoria:</label>
                <select id="categoria" name="categoria">
                    <option value="Peso Mosca" <?= $lutador['categoria']=='Peso Mosca'?'selected':'' ?>>Peso Mosca</option>
                    <option value="Peso Galo" <?= $lutador['categoria']=='Peso Galo'?'selected':'' ?>>Peso Galo</option>
                    <option value="Peso Pena" <?= $lutador['categoria']=='Peso Pena'?'selected':'' ?>>Peso Pena</option>
                    <option value="Peso Leve" <?= $lutador['categoria']=='Peso Leve'?'selected':'' ?>>Peso Leve</option>
                    <option value="Peso Meio-Médio" <?= $lutador['categoria']=='Peso Meio-Médio'?'selected':'' ?>>Peso Meio-Médio</option>
                    <option value="Peso Médio" <?= $lutador['categoria']=='Peso Médio'?'selected':'' ?>>Peso Médio</option>
                    <option value="Peso Meio-Pesado" <?= $lutador['categoria']=='Peso Meio-Pesado'?'selected':'' ?>>Peso Meio-Pesado</option>
                    <option value="Peso Pesado" <?= $lutador['categoria']=='Peso Pesado'?'selected':'' ?>>Peso Pesado</option>
                </select>
            </div>
            <div class="form-group">
                <label for="vitorias">Vitórias:</label>
                <input type="number" id="vitorias" name="vitorias" value="<?= $lutador['vitorias'] ?>">
            </div>
            <div class="form-group">
                <label for="derrotas">Derrotas:</label>
                <input type="number" id="derrotas" name="derrotas" value="<?= $lutador['derrotas'] ?>">
            </div>
            <div class="form-group">
                <label for="empates">Empates:</label>
                <input type="number" id="empates" name="empates" value="<?= $lutador['empates'] ?>">
            </div>
            <div class="form-group checkbox-group">
                <input type="checkbox" id="campeao" name="campeao" <?= $lutador['campeao'] ? 'checked' : '' ?>>
                <label for="campeao">Campeão</label>
            </div>
            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto">
                <?php if ($lutador['foto']): ?>
                    <p>Atual: <img src="<?= $lutador['foto'] ?>" width="100" alt="Foto atual"></p>
                <?php endif; ?>
            </div>
            <input type="submit" value="Atualizar">
            <a href="index.php" class="back-button">Voltar ao início</a>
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