<?php
include("conexao.php");

if (isset($_GET['pdf'])) {
    require('mc_table.php'); // Usando a extensão para tabelas com bordas completas e MultiCell

    class PDF extends PDF_MC_Table {
        function Header() {
            $this->SetFont('Arial','B',12);
            $this->Cell(0,10,utf8_decode('Relatório de Lutadores UFC'),0,1,'C');
            $this->Ln(10);
        }
    }

    $pdf = new PDF();
    $pdf->AddPage('L'); // Paisagem para mais espaço
    $pdf->SetFont('Arial', '', 8);

    // Definir larguras e alinhamentos (sem coluna de foto)
    $pdf->SetWidths(array(40, 40, 30, 15, 20, 20, 40, 20, 20, 20, 15));
    $pdf->SetAligns(array('L', 'L', 'L', 'C', 'C', 'C', 'L', 'C', 'C', 'C', 'C'));

    // Cabeçalho (em negrito)
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Row(array(
        utf8_decode('Nome'), 
        utf8_decode('Apelido'), 
        utf8_decode('País'), 
        'Idade', 
        'Altura', 
        'Peso', 
        utf8_decode('Categoria'), 
        utf8_decode('Vitórias'), 
        'Derrotas', 
        'Empates', 
        utf8_decode('Campeão')
    ));

    // Dados (fonte normal)
    $pdf->SetFont('Arial', '', 8);
    $result = $conexao->query("SELECT * FROM lutadores ORDER BY categoria, vitorias DESC");
    while ($row = $result->fetch_assoc()) {
        $campeao = $row['campeao'] ? 'Sim' : utf8_decode('Não');
        $pdf->Row(array(
            utf8_decode($row['nome']),
            utf8_decode($row['apelido']),
            utf8_decode($row['pais']),
            $row['idade'],
            $row['altura'],
            $row['peso'],
            utf8_decode($row['categoria']),
            $row['vitorias'],
            $row['derrotas'],
            $row['empates'],
            $campeao
        ));
    }
    $pdf->Output('D', 'relatorio_lutadores.pdf');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Relatório de Lutadores</title>
</head>
<body>

<header>
    <h1>Relatório de Lutadores</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Relatório de Lutadores</h2>
        <table border="1">
            <tr>
                <th>Nome</th><th>Apelido</th><th>País</th><th>Idade</th><th>Altura</th><th>Peso</th>
                <th>Categoria</th><th>Vitórias</th><th>Derrotas</th><th>Empates</th><th>Campeão</th>
            </tr>
            <?php
            $result = $conexao->query("SELECT * FROM lutadores ORDER BY categoria, vitorias DESC");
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
        <a href="relatorio.php?pdf=1" class="button">Baixar PDF</a>
        <a href="consulta.php" class="button">Voltar</a>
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