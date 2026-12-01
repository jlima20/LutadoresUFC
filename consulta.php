<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Consultar Lutadores</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid var(--border-color);
            padding: 8px;
            text-align: left;
        }
        td.actions {
            white-space: nowrap;
        }
        td.actions a {
            display: inline;
            margin: 0 5px;
        }
    </style>
</head>
<body>

<header>
    <h1>UFC - Consultar Lutadores</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Lista de Lutadores</h2>
        <?php
        if (isset($_GET['sucesso'])) {
            $msg = '';
            switch ($_GET['sucesso']) {
                case 'cadastro': $msg = 'Lutador cadastrado com sucesso!'; break;
                case 'edicao': $msg = 'Lutador atualizado com sucesso!'; break;
                case 'exclusao': $msg = 'Lutador excluído com sucesso!'; break;
            }
            if ($msg) {
                echo "<div class='message success'>$msg <span class='close' onclick='this.parentElement.style.display=\"none\";'>&times;</span></div>";
            }
        }
        ?>

        <?php
        // Consultar todos
        $result = $conexao->query("SELECT * FROM lutadores ORDER BY categoria, vitorias DESC");

        echo "<table>
        <tr>
        <th>Foto</th><th>Nome</th><th>Apelido</th><th>País</th><th>Idade</th><th>Altura</th><th>Peso</th>
        <th>Categoria</th><th>Vitórias</th><th>Derrotas</th><th>Empates</th><th>Campeão</th><th>Ações</th>
        </tr>";

        while ($row = $result->fetch_assoc()) {
            $campeao = $row['campeao'] ? "Sim" : "Não";
            $foto = $row['foto'] ? "<img src='{$row['foto']}' width='100' alt='Foto'>" : "N/A";
            echo "<tr>
                    <td>{$foto}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['apelido']}</td>
                    <td>{$row['pais']}</td>
                    <td>{$row['idade']}</td>
                    <td>{$row['altura']}</td>
                    <td>{$row['peso']}</td>
                    <td>{$row['categoria']}</td>
                    <td>{$row['vitorias']}</td>
                    <td>{$row['derrotas']}</td>
                    <td>{$row['empates']}</td>
                    <td>{$campeao}</td>
                    <td class='actions'>
                        <a href='editar.php?id={$row['id']}'>Editar</a> | 
                        <a href='excluir.php?id={$row['id']}' onclick=\"return confirm('Excluir?');\">Excluir</a>
                    </td>
                  </tr>";
        }
        echo "</table><br>";
        ?>

        <a href="relatorio.php" class="button">Gerar Relatório PDF</a>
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