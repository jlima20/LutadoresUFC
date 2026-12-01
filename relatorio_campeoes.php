<?php
include("conexao.php");
require('mc_table.php'); // Classe estendida do FPDF

$result = $conexao->query("SELECT * FROM lutadores WHERE campeao=1 ORDER BY categoria, vitorias DESC");

if (isset($_GET['pdf'])) {

    $pdf = new PDF_MC_Table();
    $pdf->AddPage('L');
    $pdf->SetFont('Arial', 'B', 10);

    // Título do PDF (com acentos convertidos)
    $pdf->Cell(0, 10, utf8_decode('Relatório de Campeões UFC'), 0, 1, 'C');
    $pdf->SetFont('Arial', '', 8);

    // Larguras e alinhamentos
    $pdf->SetWidths(array(40, 40, 20, 10, 15, 15, 40, 15, 15, 15, 15));
    $pdf->SetAligns(array('L', 'L', 'L', 'C', 'C', 'C', 'L', 'C', 'C', 'C', 'C'));

    // Cabeçalho em negrito
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Row(array(
        utf8_decode('Nome'),
        utf8_decode('Apelido'),
        utf8_decode('País'),
        utf8_decode('Idade'),
        utf8_decode('Altura'),
        utf8_decode('Peso'),
        utf8_decode('Categoria'),
        utf8_decode('Vitórias'),
        utf8_decode('Derrotas'),
        utf8_decode('Empates'),
        utf8_decode('Campeão')
    ));

    // Dados
    $pdf->SetFont('Arial', '', 8);
    while ($row = $result->fetch_assoc()) {

        $campeao = $row['campeao'] ? 'Sim' : 'Não';

        // Converter tudo para ISO antes de mandar pro PDF
        $pdf->Row(array(
            utf8_decode($row['nome']),
            utf8_decode($row['apelido']),
            utf8_decode($row['pais']),
            utf8_decode($row['idade']),
            utf8_decode($row['altura']),
            utf8_decode($row['peso']),
            utf8_decode($row['categoria']),
            utf8_decode($row['vitorias']),
            utf8_decode($row['derrotas']),
            utf8_decode($row['empates']),
            utf8_decode($campeao)
        ));
    }

    $pdf->Output('D', 'relatorio_campeoes.pdf');
    exit;
}

// HTML normal continua igual
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Relatório de Campeões</title>
</head>
<body>

<header>
    <h1>Relatório de Campeões</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Relatório de Campeões</h2>
        <table border="1">
            <tr>
                <th>Nome</th><th>Apelido</th><th>País</th><th>Idade</th><th>Altura</th><th>Peso</th>
                <th>Categoria</th><th>Vitórias</th><th>Derrotas</th><th>Empates</th><th>Campeão</th>
            </tr>
            <?php
            $result->data_seek(0); // Reset query para HTML
            while ($row = $result->fetch_assoc()) {
                $campeao = $row['campeao'] ? "Sim" : "Não";
                echo "<tr>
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
                      </tr>";
            }
            ?>
        </table>
        <a href="relatorio_campeoes.php?pdf=1" class="button">Baixar PDF</a>
        <a href="campeoes.php" class="button">Voltar</a>
    </div>
</div>

<footer>
    <p>Projeto por João Lima | 
    <a href="https://instagram.com/limajv16">Instagram</a>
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