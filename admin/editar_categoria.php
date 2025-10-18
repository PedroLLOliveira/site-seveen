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
    // 2. Busca os dados da categoria específica
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
    $stmt->execute([$id]);
    $categoria = $stmt->fetch();

    if (!$categoria) {
        // Se não encontrou, volta para a lista
        header("Location: categorias.php?erro=" . urlencode("Categoria não encontrada."));
        exit;
    }

} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .header { background-color: #0033a0; color: white; padding: 1rem; }
        .header h1 { margin: 0; }
        .container { max-width: 600px; margin: 2rem auto; padding: 2rem; background-color: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #007bff; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .btn-back { display: inline-block; margin-bottom: 1rem; text-decoration: none; color: #0033a0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Editar Categoria</h1>
    </div>

    <div class="container">
        <a href="categorias.php" class="btn-back">&larr; Voltar para a lista</a>
        
        <form action="salvar_categoria.php" method="POST">
            
            <input type="hidden" name="id" value="<?php echo $categoria['id']; ?>">

            <div class="form-group">
                <label for="nome">Nome da Categoria:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($categoria['nome']); ?>" required>
            </div>

            <button type="submit" class="btn-submit">Atualizar Categoria</button>
        </form>
    </div>
</body>
</html>