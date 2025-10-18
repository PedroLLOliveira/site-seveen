<?php
include 'auth_check.php';
include '../includes/db.php';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Coleta os dados do formulário
    $nome = $_POST['nome'];
    
    // Verifica se é uma edição (se o ID foi enviado)
    $id = $_POST['id'] ?? null;

    if (empty($nome)) {
        header("Location: categorias.php?erro=" . urlencode("O nome não pode ser vazio."));
        exit;
    }

    try {
        // 3. Lógica do Banco de Dados (INSERT ou UPDATE)
        
        if ($id) {
            // Se $id existe, é uma ATUALIZAÇÃO (UPDATE)
            $sql = "UPDATE categorias SET nome = ? WHERE id = ?";
            $params = [$nome, $id];
            $mensagem_sucesso = "Categoria atualizada com sucesso!";

        } else {
            // Se $id não existe, é uma CRIAÇÃO (INSERT)
            $sql = "INSERT INTO categorias (nome) VALUES (?)";
            $params = [$nome];
            $mensagem_sucesso = "Categoria adicionada com sucesso!";
        }

        // 4. Executa a query
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // 5. Redireciona de volta para a lista
        header("Location: categorias.php?sucesso=" . urlencode($mensagem_sucesso));
        exit;

    } catch (PDOException $e) {
        die("Erro ao salvar categoria: " . $e->getMessage());
    }

} else {
    // Se alguém tentar acessar este arquivo diretamente, redireciona
    header("Location: categorias.php");
    exit;
}
?>