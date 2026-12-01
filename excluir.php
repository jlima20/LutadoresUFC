<?php
include("conexao.php");
$id = intval($_GET['id']);
$conexao->query("DELETE FROM lutadores WHERE id=$id");

// Ajuste no redirecionamento: Se veio da busca, volta para lá com o termo
if (isset($_GET['from']) && $_GET['from'] == 'busca' && isset($_GET['busca'])) {
    $redirect = 'busca.php?busca=' . urlencode($_GET['busca']) . '&sucesso=exclusao';
} else {
    $redirect = 'consulta.php?sucesso=exclusao';
}
header("Location: $redirect");
exit;
?>