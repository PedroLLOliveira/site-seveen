<?php
include 'auth_check.php';
include '../includes/db.php';

// 1. Verifica se o ID foi passado na URL
if (!isset($_GET['id'])) {
    header("Location: categorias.php");
    exit;
}
$id = $_GET['id'];

try {
    // 2. Deleta o registro da categoria no banco de dados
    // NOTA: Graças ao "ON DELETE SET NULL" que definimos no banco,
    // todos os produtos que usavam esta categoria terão seu 'categoria_id'
    // automaticamente definido como NULL. Eles não serão apagados.
    
    $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
    $stmt->execute([$id]);

    // 3. Redireciona de volta para a lista
    header("Location: categorias.php?sucesso=" . urlencode("Categoria deletada com sucesso!"));
    exit;

} catch (PDOException $e) {
    // Se der erro (ex: chave estrangeira protegida), captura aqui
    header("Location: categorias.php?erro=" . urlencode("Erro ao deletar categoria: " . $e->getMessage()));
    exit;
}
?>