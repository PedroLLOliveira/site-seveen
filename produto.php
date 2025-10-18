<?php
// Inclui o cabeçalho
include 'includes/header.php';

// Pega o ID do produto da URL
$produto_id = $_GET['id'] ?? 0;

try {
    // Busca o produto específico no banco
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$produto_id]);
    $produto = $stmt->fetch();

    if ($produto) {
        // Exibe os detalhes do produto
        // (Você pode criar um layout melhor para isso com CSS)
        
        echo "<div style='background-color: white; padding: 2rem; border-radius: 8px;'>";
        echo "  <img src='uploads/" . htmlspecialchars($produto['imagem_url']) . "' alt='" . htmlspecialchars($produto['nome']) . "' style='width: 100%; max-width: 400px; border-radius: 8px;'>";
        echo "  <h1>" . htmlspecialchars($produto['nome']) . "</h1>";
        echo "  <p class='preco' style='font-size: 2rem; font-weight: 700; color: var(--azul-principal);'>" . number_format($produto['preco'], 2, ',', '.') . "</p>";
        echo "  <p style='margin-top: 1rem;'>" . nl2br(htmlspecialchars($produto['descricao'])) . "</p>"; // nl2br preserva quebras de linha

        // --- O BOTÃO ATUALIZADO ---
        echo "  <button class='btn-comprar' style='max-width: 300px; margin-top: 1.5rem;' onclick=\"addToCart(
                    {$produto['id']},
                    '" . addslashes(htmlspecialchars($produto['nome'])) . "', 
                    {$produto['preco']},
                    '" . addslashes(htmlspecialchars($produto['imagem_url'])) . "'
                )\">
                    Adicionar ao Carrinho
                </button>";
        // --- FIM DO BOTÃO ---
        echo "</div>";

    } else {
        echo "<h2>Produto não encontrado.</h2>";
        echo "<p>Este produto não existe ou foi removido.</p>";
    }

} catch (PDOException $e) {
    echo "Erro ao buscar produto: " . $e->getMessage();
}

?>

<?php
// Inclui o rodapé
include 'includes/footer.php';
?>