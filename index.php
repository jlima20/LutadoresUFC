<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>UFC - Menu</title>
</head>
<body>

<header>
    <h1>UFC</h1>
    <button id="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
</header>

<div class="container">
    <div class="card">
        <h2>Menu Principal</h2>
        <?php
        if (isset($_GET['sucesso'])) {
            $msg = '';
            switch ($_GET['sucesso']) {
                case 'cadastro': $msg = 'Lutador cadastrado com sucesso!'; break;
            }
            if ($msg) {
                echo "<div class='message success'>$msg <span class='close' onclick='this.parentElement.style.display=\"none\";'>&times;</span></div>";
            }
        }
        ?>
        <p>Sistema de Gerenciamento de Lutadores do UFC</p>
        <ul>
            <li><a href="cadastrar.php">Cadastrar Lutador</a></li>
            <li><a href="busca.php">Buscar Lutador Individual</a></li> 
            <li><a href="consulta.php">Consultar Lutadores</a></li>
            <li><a href="campeoes.php">Todos os Campeões</a></li>
            <li><a href="por_categoria.php">Lutadores por Categoria</a></li>
            <li><a href="graficos.php">Ver Gráficos</a></li>
        </ul>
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