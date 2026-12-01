<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Todos os Campeões</title>
    <style>
        table {
            border-collapse: collapse; /* Bordas consistentes */
            width: 100%;
        }
        th, td {
            border: 1px solid var(--border-color);
            padding: 8px;
            text-align: left;
        }
        td.actions {
            white-space: nowrap; /* Impede quebra de linha nas ações */
        }
    </style>
</head>
<body>

<header>
    <h1>UFC - Todos os Campeões</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Todos os Campeões</h2>
        <?php
        $campeoes = $conexao->query("SELECT * FROM lutadores WHERE campeao=1 ORDER BY categoria, vitorias DESC");

        if ($campeoes->num_rows > 0) {
            echo "<table>
            <tr>
            <th>Foto</th><th>Nome</th><th>Apelido</th><th>País</th><th>Idade</th><th>Altura</th><th>Peso</th>
            <th>Categoria</th><th>Vitórias</th><th>Derrotas</th><th>Empates</th>
            </tr>";

            while ($c = $campeoes->fetch_assoc()) {
                $foto = $c['foto'] ? "<img src='{$c['foto']}' width='100' alt='Foto'>" : "N/A";
                echo "<tr>
                        <td>{$foto}</td>
                        <td>{$c['nome']}</td>
                        <td>{$c['apelido']}</td>
                        <td>{$c['pais']}</td>
                        <td>{$c['idade']}</td>
                        <td>{$c['altura']}</td>
                        <td>{$c['peso']}</td>
                        <td>{$c['categoria']}</td>
                        <td>{$c['vitorias']}</td>
                        <td>{$c['derrotas']}</td>
                        <td>{$c['empates']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "Nenhum campeão cadastrado.";
        }
        ?>
        <a href="relatorio_campeoes.php" class="button">Gerar Relatório PDF</a>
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