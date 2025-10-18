<?php
// 1. VERIFICA A AUTENTICAÇÃO
include 'auth_check.php';
// 2. INCLUI A CONEXÃO COM O BANCO
include '../includes/db.php';

try {
    // 3. BUSCA OS PRODUTOS (COM O NOME DA CATEGORIA)
    // Usamos LEFT JOIN para pegar o 'nome' da categoria na tabela 'categorias'
    $stmt = $pdo->query("
        SELECT p.*, c.nome AS categoria_nome 
        FROM produtos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id
        ORDER BY p.id DESC
    ");
    $produtos = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao buscar produtos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .header { background-color: #0033a0; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 1.5rem; }
        .header a { color: white; text-decoration: none; padding: 0.5rem; background-color: #0056b3; border-radius: 4px; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 1rem; background-color: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn-add { display: inline-block; background-color: #28a745; color: white; padding: 0.75rem 1rem; text-decoration: none; border-radius: 4px; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        td img { max-width: 50px; height: auto; border-radius: 4px; }
        .actions a { text-decoration: none; padding: 0.25rem 0.5rem; border-radius: 4px; margin-right: 5px; }
        .edit { background-color: #ffc107; color: #333; }
        .delete { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Gerenciar Produtos</h1>
        <div>
            <a href="categorias.php" style="margin-right: 10px; background-color: #007bff;">Gerenciar Categorias</a>
            <a href="login.php?logout=true">Sair</a>
        </div>
    </div>

    <div class="container">
        <a href="adicionar_produto.php" class="btn-add">Adicionar Novo Produto</a>
        
        <?php if (isset($_GET['sucesso'])): ?>
            <p style="color: green;"><?php echo htmlspecialchars($_GET['sucesso']); ?></p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><?php echo $produto['id']; ?></td>
                    <td>
                        <img src="../uploads/<?php echo htmlspecialchars($produto['imagem_url']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                    </td>
                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                    <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($produto['categoria_nome']); ?></td>
                    <td class="actions">
                        <a href="editar_produto.php?id=<?php echo $produto['id']; ?>" class="edit">Editar</a>
                        <a href="deletar_produto.php?id=<?php echo $produto['id']; ?>" class="delete" onclick="return confirm('Tem certeza que deseja deletar este produto?');">Deletar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>