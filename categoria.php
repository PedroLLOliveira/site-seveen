<?php
// Inclui o cabeçalho
include 'includes/header.php';

// Pega o ID da categoria da URL
$categoria_id = $_GET['id'] ?? 0;

// Busca o nome da categoria para o título
$categoria_nome = "Categoria";
try {
    $stmt_cat = $pdo->prepare("SELECT nome FROM categorias WHERE id = ?");
    $stmt_cat->execute([$categoria_id]);
    $categoria_nome = $stmt_cat->fetchColumn();
    if (!$categoria_nome) {
        $categoria_nome = "Categoria não encontrada";
    }
} catch (PDOException $e) {
    // Silencioso
}
?>

<h2><?php echo htmlspecialchars($categoria_nome); ?></h2>

<section class="grid-produtos">
    <?php
    try {
        // Busca os produtos FILTRADOS por categoria
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE categoria_id = ? ORDER BY nome");
        $stmt->execute([$categoria_id]);
        
        if ($stmt->rowCount() == 0) {
            echo "<p>Nenhum produto encontrado nesta categoria.</p>";
        }

        while ($row = $stmt->fetch()) {
            echo "<div class='card-produto'>";
            echo "  <img src='uploads/" . htmlspecialchars($row['imagem_url']) . "' alt='" . htmlspecialchars($row['nome']) . "'>";
            echo "  <div class='card-produto-info'>";
            echo "      <h3>" . htmlspecialchars($row['nome']) . "</h3>";
            echo "      <p class='preco'>R$ " . number_format($row['preco'], 2, ',', '.') . "</p>";
            
            // --- O BOTÃO ATUALIZADO ---
            echo "      <button class='btn-comprar' onclick=\"addToCart(
                        {$row['id']},
                        '" . addslashes(htmlspecialchars($row['nome'])) . "', 
                        {$row['preco']},
                        '" . addslashes(htmlspecialchars($row['imagem_url'])) . "'
                    )\">
                        Adicionar ao Carrinho
                    </button>";
            // --- FIM DO BOTÃO ---
            
            echo "  </div>"; // Fim do card-produto-info
            echo "</div>"; // Fim do card-produto
        }

    } catch (PDOException $e) {
        echo "Erro ao buscar produtos: " . $e->getMessage();
    }
    ?>
</section>

<?php
// Inclui o rodapé
include 'includes/footer.php';
?>