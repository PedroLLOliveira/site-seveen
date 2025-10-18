<?php
// 1. VERIFICA A AUTENTICAÇÃO
include 'auth_check.php';
// 2. INCLUI A CONEXÃO COM O BANCO
include '../includes/db.php';

// 3. BUSCA AS CATEGORIAS EXISTENTES
try {
    $stmt = $pdo->query("SELECT * FROM categorias ORDER BY nome");
    $categorias = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao buscar categorias: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Categorias</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .header { background-color: #0033a0; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 1.5rem; }
        .header a { color: white; text-decoration: none; padding: 0.5rem; background-color: #0056b3; border-radius: 4px; }
        .container { max-width: 1000px; margin: 2rem auto; display: flex; gap: 2rem; }
        
        /* Formulário de Adicionar */
        .form-container { flex: 1; background-color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); align-self: flex-start; }
        .form-container h2 { margin-top: 0; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }

        /* Tabela de Listagem */
        .table-container { flex: 2; background-color: white; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { text-decoration: none; padding: 0.25rem 0.5rem; border-radius: 4px; margin-right: 5px; }
        .edit { background-color: #ffc107; color: #333; }
        .delete { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Gerenciar Categorias</h1>
        <div>
            <a href="index.php" style="margin-right: 10px;">Gerenciar Produtos</a>
            <a href="login.php?logout=true">Sair</a>
        </div>
    </div>

    <div class="container">
        <div class="form-container">
            <h2>Adicionar Nova Categoria</h2>
            
            <?php if (isset($_GET['sucesso'])): ?>
                <p style="color: green;"><?php echo htmlspecialchars($_GET['sucesso']); ?></p>
            <?php endif; ?>
            <?php if (isset($_GET['erro'])): ?>
                <p style="color: red;"><?php echo htmlspecialchars($_GET['erro']); ?></p>
            <?php endif; ?>
            
            <form action="salvar_categoria.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome da Categoria:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                <button type="submit" class="btn-submit">Salvar Categoria</button>
            </form>
        </div>

        <div class="table-container">
            <h2>Categorias Existentes</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $categoria): ?>
                    <tr>
                        <td><?php echo $categoria['id']; ?></td>
                        <td><?php echo htmlspecialchars($categoria['nome']); ?></td>
                        <td class="actions">
                            <a href="editar_categoria.php?id=<?php echo $categoria['id']; ?>" class="edit">Editar</a>
                            <a href="deletar_categoria.php?id=<?php echo $categoria['id']; ?>" class="delete" onclick="return confirm('Atenção: Os produtos desta categoria não serão deletados, mas ficarão sem categoria. Deseja continuar?');">Deletar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>