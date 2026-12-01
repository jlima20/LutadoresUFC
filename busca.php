<?php
include("conexao.php");

$lutador = null;
$termo = ''; // Para armazenar o termo de busca

if (isset($_GET['busca'])) { // Mudado para GET
    $termo = $conexao->real_escape_string($_GET['busca']);
    $sql = "SELECT * FROM lutadores WHERE nome LIKE '%$termo%' OR id = '$termo' LIMIT 1";
    $result = $conexao->query($sql);
    if ($result->num_rows > 0) {
        $lutador = $result->fetch_assoc();
    }
}

if (isset($_GET['pdf']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    require('mc_table.php');

    class PDF extends PDF_MC_Table {
        function Header() {
            $this->SetFont('Arial','B',12);
            $this->Cell(0,10,utf8_decode('Relatório Individual de Lutador UFC'),0,1,'C');
            $this->Ln(10);
        }
    }

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 10);

    // Buscar dados do lutador
    $sql = "SELECT * FROM lutadores WHERE id = $id";
    $result = $conexao->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Cabeçalhos e dados em tabela simples
        $pdf->SetWidths(array(60, 130));
        $pdf->SetAligns(array('L', 'L'));

        $pdf->SetFont('Arial', 'B', 10);

        $pdf->SetFont('Arial', '', 10);
        $pdf->Row(array('Nome:', utf8_decode($row['nome'])));
        $pdf->Row(array('Apelido:', utf8_decode($row['apelido'])));
        $pdf->Row(array(utf8_decode('País:'), utf8_decode($row['pais'])));
        $pdf->Row(array('Idade:', $row['idade']));
        $pdf->Row(array('Altura:', $row['altura']));
        $pdf->Row(array('Peso:', $row['peso']));
        $pdf->Row(array('Categoria:', utf8_decode($row['categoria'])));
        $pdf->Row(array(utf8_decode('Vitórias:'), $row['vitorias']));
        $pdf->Row(array('Derrotas:', $row['derrotas']));
        $pdf->Row(array('Empates:', $row['empates']));
        $pdf->Row(array(utf8_decode('Campeão:'), $row['campeao'] ? 'Sim' : utf8_decode('Não')));

    }

    $pdf->Output('D', 'relatorio_individual.pdf');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Buscar Lutador</title>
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
        td.actions a {
            display: inline; /* Garante que links fiquem na mesma linha */
            margin: 0 5px; /* Espaçamento entre links */
        }
    </style>
</head>
<body>

<header>
    <h1>UFC - Buscar Lutador Individual</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Buscar Lutador</h2>
        <?php
        if (isset($_GET['sucesso'])) {
            $msg = '';
            switch ($_GET['sucesso']) {
                case 'edicao': $msg = 'Lutador atualizado com sucesso!'; break;
                case 'exclusao': $msg = 'Lutador excluído com sucesso!'; break;
            }
            if ($msg) {
                echo "<div class='message success'>$msg <span class='close' onclick='this.parentElement.style.display=\"none\";'>&times;</span></div>";
            }
        }
        ?>
        <form method="GET" class="compact-form"> <!-- Mudado para GET -->
            <div class="form-group">
                <label for="busca">Nome ou ID do Lutador:</label>
                <input type="text" id="busca" name="busca" value="<?= htmlspecialchars($termo) ?>" required> <!-- Pré-preenche se veio de redirecionamento -->
            </div>
            <input type="submit" value="Buscar">
        </form>

        <?php if ($lutador): ?>
            <h3>Resultado da Busca</h3>
            <table>
                <tr><th>Foto</th><th>Nome</th><th>Apelido</th><th>País</th><th>Idade</th><th>Altura</th><th>Peso</th>
                <th>Categoria</th><th>Vitórias</th><th>Derrotas</th><th>Empates</th><th>Campeão</th><th>Ações</th></tr>
                <tr>
                    <td><?= $lutador['foto'] ? "<img src='{$lutador['foto']}' width='100' alt='Foto'>" : "N/A" ?></td>
                    <td><?= $lutador['nome'] ?></td>
                    <td><?= $lutador['apelido'] ?></td>
                    <td><?= $lutador['pais'] ?></td>
                    <td><?= $lutador['idade'] ?></td>
                    <td><?= $lutador['altura'] ?></td>
                    <td><?= $lutador['peso'] ?></td>
                    <td><?= $lutador['categoria'] ?></td>
                    <td><?= $lutador['vitorias'] ?></td>
                    <td><?= $lutador['derrotas'] ?></td>
                    <td><?= $lutador['empates'] ?></td>
                    <td><?= $lutador['campeao'] ? "Sim" : "Não" ?></td>
                    <td class="actions">
                        <a href="editar.php?id=<?= $lutador['id'] ?>&from=busca&busca=<?= urlencode($termo) ?>">Editar</a> | 
                        <a href="excluir.php?id=<?= $lutador['id'] ?>&from=busca&busca=<?= urlencode($termo) ?>" onclick="return confirm('Excluir?');">Excluir</a> <!-- Adicionado &from=busca&busca=termo -->
                    </td>
                </tr>
            </table>
            <a href="busca.php?pdf=1&id=<?= $lutador['id'] ?>" class="button">Gerar Relatório PDF Individual</a>
        <?php elseif (isset($_GET['busca'])): ?> <!-- Mudado para GET -->
            <p>Nenhum lutador encontrado com o termo informado.</p>
        <?php endif; ?>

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