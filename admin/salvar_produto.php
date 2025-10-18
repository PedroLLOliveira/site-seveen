<?php
include 'auth_check.php';
include '../includes/db.php';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Coleta os dados do formulário
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $categoria_id = $_POST['categoria_id'];
    
    // Verifica se é uma edição (se o ID foi enviado)
    $id = $_POST['id'] ?? null;
    $imagem_antiga = $_POST['imagem_antiga'] ?? null;
    $nome_imagem = $imagem_antiga; // Assume a imagem antiga por padrão

    // 2. Lógica de Upload da Imagem
    // Verifica se um *novo* arquivo de imagem foi enviado
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        
        $target_dir = "../uploads/"; // O '..' é para subir um nível
        
        // Cria um nome de arquivo único para evitar sobrescrever
        $nome_imagem = uniqid() . '_' . basename($_FILES["imagem"]["name"]);
        $target_file = $target_dir . $nome_imagem;

        // Tenta mover o arquivo enviado para a pasta /uploads
        if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $target_file)) {
            // Sucesso no upload da nova imagem
            // Se for uma edição e a imagem antiga existir, deleta a antiga
            if ($id && $imagem_antiga && file_exists($target_dir . $imagem_antiga)) {
                unlink($target_dir . $imagem_antiga);
            }
        } else {
            // Falha no upload
            die("Erro ao fazer upload da nova imagem.");
        }
    }

    try {
        // 3. Lógica do Banco de Dados (INSERT ou UPDATE)
        
        if ($id) {
            // Se $id existe, é uma ATUALIZAÇÃO (UPDATE)
            $sql = "UPDATE produtos 
                    SET nome = ?, descricao = ?, preco = ?, categoria_id = ?, imagem_url = ?
                    WHERE id = ?";
            $params = [$nome, $descricao, $preco, $categoria_id, $nome_imagem, $id];
            $mensagem_sucesso = "Produto atualizado com sucesso!";

        } else {
            // Se $id não existe, é uma CRIAÇÃO (INSERT)
            $sql = "INSERT INTO produtos (nome, descricao, preco, categoria_id, imagem_url) 
                    VALUES (?, ?, ?, ?, ?)";
            $params = [$nome, $descricao, $preco, $categoria_id, $nome_imagem];
            $mensagem_sucesso = "Produto adicionado com sucesso!";
        }

        // 4. Executa a query
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // 5. Redireciona de volta para o index com mensagem de sucesso
        header("Location: index.php?sucesso=" . urlencode($mensagem_sucesso));
        exit;

    } catch (PDOException $e) {
        die("Erro ao salvar produto: " . $e->getMessage());
    }

} else {
    // Se alguém tentar acessar este arquivo diretamente, redireciona
    header("Location: index.php");
    exit;
}
?>