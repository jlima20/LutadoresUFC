<?php
include("conexao.php");

$categorias = [
    'Peso Mosca', 'Peso Galo', 'Peso Pena', 'Peso Leve',
    'Peso Meio-Médio', 'Peso Médio', 'Peso Meio-Pesado', 'Peso Pesado'
];

if (isset($_GET['pdf'])) {

    require('fpdf/fpdf.php');

    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial','B',12);
            $this->Cell(0,10,utf8_decode('Relatório de Lutadores por Categoria UFC'),0,1,'C');
            $this->Ln(5);
        }
    }

    $pdf = new PDF();
    $pdf->AddPage('L');
    $pdf->SetFont('Arial','',8);

    // Cabeçalhos
    $headers = array('Nome', 'Apelido', 'Pais', 'Idade', 'Altura', 'Peso', 'Categoria', 'Vitorias', 'Derrotas', 'Empates', 'Campeão');

    // Larguras ajustadas
    $w = array(35, 30, 20, 12, 12, 12, 35, 15, 15, 15, 15);

    // Centralização
    $total_width = array_sum($w);
    $page_width = 277; 
    $x_center = ($page_width - $total_width) / 2;

    foreach ($categorias as $cat) {

        //  Título CENTRALIZADO da categoria
        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(0,10,utf8_decode($cat),0,1,'C'); // ALTERADO PARA CENTRALIZAR

        // Cabeçalho da tabela
        $pdf->SetFont('Arial','B',8);
        $pdf->SetX($x_center);
        foreach ($headers as $key => $header) {
            $pdf->Cell($w[$key], 7, utf8_decode($header), 1, 0, 'C');
        }
        $pdf->Ln();

        // Dados
        $result = $conexao->query("SELECT * FROM lutadores WHERE categoria='$cat' ORDER BY vitorias DESC");
        $pdf->SetFont('Arial','',8);

        while ($row = $result->fetch_assoc()) {
            $campeao = $row['campeao'] ? 'Sim' : 'Nao';

            $pdf->SetX($x_center);

            $pdf->Cell($w[0], 6, utf8_decode($row['nome']), 1);
            $pdf->Cell($w[1], 6, utf8_decode($row['apelido']), 1);
            $pdf->Cell($w[2], 6, utf8_decode($row['pais']), 1);
            $pdf->Cell($w[3], 6, $row['idade'], 1, 0, 'R');
            $pdf->Cell($w[4], 6, $row['altura'], 1, 0, 'R');
            $pdf->Cell($w[5], 6, $row['peso'], 1, 0, 'R');
            $pdf->Cell($w[6], 6, utf8_decode($row['categoria']), 1);
            $pdf->Cell($w[7], 6, $row['vitorias'], 1, 0, 'R');
            $pdf->Cell($w[8], 6, $row['derrotas'], 1, 0, 'R');
            $pdf->Cell($w[9], 6, $row['empates'], 1, 0, 'R');
            $pdf->Cell($w[10], 6, $campeao, 1, 0, 'R');

            $pdf->Ln();
        }

        $pdf->Ln(8);
    }

    $pdf->Output('D', 'relatorio_por_categoria.pdf');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Relatório por Categoria</title>
</head>
<body>

<header>
    <h1>Relatório por Categoria</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Relatório por Categoria</h2>

        <?php
        foreach ($categorias as $cat) {
            echo "<h3>$cat</h3>";
            $result = $conexao->query("SELECT * FROM lutadores WHERE categoria='$cat' ORDER BY vitorias DESC");

            echo "<table border='1'>
                  <tr><th>Nome</th><th>Apelido</th><th>País</th><th>Idade</th><th>Altura</th><th>Peso</th>
                  <th>Categoria</th><th>Vitórias</th><th>Derrotas</th><th>Empates</th><th>Campeão</th></tr>";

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

            echo "</table><br>";
        }
        ?>

        <a href="relatorio_por_categoria.php?pdf=1" class="button">Baixar PDF</a>
        <a href="por_categoria.php" class="button">Voltar</a>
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
