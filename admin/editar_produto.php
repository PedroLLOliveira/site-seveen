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
    // 2. Busca os dados do produto específico
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    $produto = $stmt->fetch();

    if (!$produto) {
        // Se não encontrou o produto, volta para o index
        header("Location: index.php");
        exit;
    }

    // 3. Busca todas as categorias para o <select>
    $stmt_cat = $pdo->query("SELECT * FROM categorias ORDER BY nome");
    $categorias = $stmt_cat->fetchAll();

} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .header { background-color: #0033a0; color: white; padding: 1rem; }
        .header h1 { margin: 0; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; background-color: white; border-radius: 8px; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #007bff; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .btn-back { display: inline-block; margin-bottom: 1rem; text-decoration: none; color: #0033a0; }
        .current-image { margin-top: 10px; }
        .current-image img { max-width: 100px; height: auto; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Editar Produto: <?php echo htmlspecialchars($produto['nome']); ?></h1>
    </div>

    <div class="container">
        <a href="index.php" class="btn-back">&larr; Voltar para a lista</a>
        
        <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
            
            <input type="hidden" name="imagem_antiga" value="<?php echo htmlspecialchars($produto['imagem_url']); ?>">

            <div class="form-group">
                <label for="nome">Nome do Produto:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" rows="4"><?php echo htmlspecialchars($produto['descricao']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="preco">Preço (Ex: 99.90):</label>
                <input type="number" id="preco" name="preco" step="0.01" value="<?php echo $produto['preco']; ?>" required>
            </div>

            <div class="form-group">
                <label for="categoria_id">Categoria:</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo $categoria['id']; ?>" <?php echo ($categoria['id'] == $produto['categoria_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($categoria['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="imagem">Nova Imagem do Produto (opcional):</label>
                <p>Se não enviar uma nova imagem, a atual será mantida.</p>
                <input type="file" id="imagem" name="imagem" accept="image/*">
                <div class="current-image">
                    <p>Imagem Atual:</p>
                    <img src="../uploads/<?php echo htmlspecialchars($produto['imagem_url']); ?>" alt="Imagem atual">
                </div>
            </div>

            <button type="submit" class="btn-submit">Atualizar Produto</button>
        </form>
    </div>
</body>
</html>