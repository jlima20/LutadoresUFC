<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Lutadores por Categoria</title>
</head>
<body>

<header>
    <h1>UFC - Lutadores por Categoria</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Lutadores por Categoria</h2>
        <div class="category-grid">
            <?php
            $categorias = [
                'Peso Mosca', 'Peso Galo', 'Peso Pena', 'Peso Leve',
                'Peso Meio-Médio', 'Peso Médio', 'Peso Meio-Pesado', 'Peso Pesado'
            ];

            foreach ($categorias as $cat) {
                echo "<div class='category-item'>";
                echo "<h3>$cat</h3>";
                $res = $conexao->query("SELECT nome, vitorias FROM lutadores WHERE categoria='$cat' ORDER BY vitorias DESC");
                if ($res->num_rows > 0) {
                    while ($r = $res->fetch_assoc()) {
                        echo "{$r['nome']} - Vitórias: {$r['vitorias']}<br>";
                    }
                } else {
                    echo "Nenhum lutador nessa categoria.";
                }
                echo "</div>";
            }
            ?>
        </div>
        <a href="relatorio_por_categoria.php" class="button">Gerar Relatório PDF</a>
        <a href="index.php" class="button">Voltar ao Início</a>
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