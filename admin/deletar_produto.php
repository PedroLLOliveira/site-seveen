<?php
include 'auth_check.php';
include '../includes/db.php';

// 1. Verifica se o ID foi passado na URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

try {
    // 2. Antes de deletar, busca o nome da imagem para apagá-la do servidor
    $stmt = $pdo->prepare("SELECT imagem_url FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    $imagem = $stmt->fetchColumn(); // Pega apenas a primeira coluna (imagem_url)

    if ($imagem) {
        $caminho_imagem = "../uploads/" . $imagem;
        // Verifica se o arquivo existe e o deleta
        if (file_exists($caminho_imagem)) {
            unlink($caminho_imagem);
        }
    }

    // 3. Deleta o registro do produto no banco de dados
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->execute([$id]);

    // 4. Redireciona de volta para o index
    header("Location: index.php?sucesso=" . urlencode("Produto deletado com sucesso!"));
    exit;

} catch (PDOException $e) {
    die("Erro ao deletar produto: " . $e->getMessage());
}
?>