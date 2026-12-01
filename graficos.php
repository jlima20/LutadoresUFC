<?php
include("conexao.php");

$categorias = [
    'Peso Mosca', 'Peso Galo', 'Peso Pena', 'Peso Leve',
    'Peso Meio-Médio', 'Peso Médio', 'Peso Meio-Pesado', 'Peso Pesado'
];

$data = [];
foreach ($categorias as $cat) {
    $res = $conexao->query("SELECT AVG(vitorias) as media FROM lutadores WHERE categoria='$cat'");
    $data[] = $res->fetch_assoc()['media'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Gráficos</title>
    <style>
        .button-group {
            display: flex;
            justify-content: center;
            gap: 10px; /* Espaçamento entre botões */
            margin-top: 20px;
        }
        .button {
            flex: 1; /* Faz os botões crescerem igualmente */
            max-width: 250px; /* Limita o tamanho máximo para evitar expansão excessiva */
            border: none; /* Remove o contorno padrão de botões */
            outline: none; /* Remove outline em focus */
            padding: 12px 20px; /* Garante padding igual */
            box-sizing: border-box; /* Inclui padding no width */
            text-align: center;
            cursor: pointer; /* Garante cursor pointer em ambos */
        }
    </style>
</head>
<body>
    <script>
        // Aplicar dark mode imediatamente após o body carregar
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }
    </script>

<header>
    <h1>UFC - Gráficos Estatísticos</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h3>Gráfico: Vitórias Médias por Categoria</h3>
        <canvas id="grafico" width="800" height="400"></canvas>
        <div class="button-group">
            <button onclick="downloadPDF()" class="button">Baixar Gráfico em PDF</button>
            <a href="index.php" class="button">Voltar ao Início</a>
        </div>
    </div>
</div>

<footer>
    <p>Projeto por João Lima | 
    <a href="https://instagram.com/limajv16">Instagram</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
}

const ctx = document.getElementById('grafico').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($categorias) ?>,
        datasets: [{ label: 'Vitórias Médias', data: <?= json_encode($data) ?>, backgroundColor: 'rgba(0, 123, 255, 0.6)', borderColor: 'rgba(0, 123, 255, 1)', borderWidth: 1 }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        },
        responsive: true
    }
});

function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('landscape'); // Modo paisagem para caber melhor
    const canvas = document.getElementById('grafico');
    const imgData = canvas.toDataURL('image/png');
    
    // Adicionar título
    pdf.setFontSize(16);
    pdf.text('Gráfico: Vitórias Médias por Categoria', 10, 10);
    
    // Adicionar imagem do gráfico
    pdf.addImage(imgData, 'PNG', 10, 20, 270, 135); // Ajuste as dimensões conforme necessário
    
    pdf.save('grafico_vitorias_medias.pdf');
}
</script>

</body>
</html>