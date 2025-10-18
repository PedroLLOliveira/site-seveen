<?php
// Inclui o cabeçalho (que já tem a conexão com o banco)
include 'includes/header.php';
?>

<div style="background-color: #0033a0; color: white; padding: 3rem 1rem; text-align: center; border-radius: 8px; margin-bottom: 2rem;">
    <h2>Bem-vindo à LG SEVEEN</h2>
    <p>As melhores marcas estão aqui.</p>
</div>

<h2>Produtos em Destaque</h2>

<section class="grid-produtos">
    <?php
    try {
        // Busca os produtos mais recentes do banco (cadastrados no /admin)
        $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC LIMIT 12");
        
        if ($stmt->rowCount() == 0) {
            echo "<p>Nenhum produto cadastrado no momento.</p>";
        }

        while ($row = $stmt->fetch()) {
            echo "<div class='card-produto'>";
            
            // Div da Imagem e Overlay
            echo "  <div class='card-produto-imagem'>";
            echo "      <a href='produto.php?id={$row['id']}'>"; // Link na imagem
            echo "          <img src='uploads/" . htmlspecialchars($row['imagem_url']) . "' alt='" . htmlspecialchars($row['nome']) . "'>";
            echo "      </a>";
            echo "      <div class='card-produto-overlay'>";
            // --- O BOTÃO DENTRO DO OVERLAY ---
            echo "          <button class='btn-comprar' onclick=\"addToCart(
                                {$row['id']},
                                '" . addslashes(htmlspecialchars($row['nome'])) . "', 
                                {$row['preco']},
                                '" . addslashes(htmlspecialchars($row['imagem_url'])) . "'
                            )\">
                                Adicionar ao Carrinho
                            </button>";
            echo "      </div>";
            echo "  </div>";

            // Informações abaixo da imagem
            echo "  <div class='card-produto-info'>";
            echo "      <a href='produto.php?id={$row['id']}' style='text-decoration:none;'>"; // Link no nome
            echo "          <h3>" . htmlspecialchars($row['nome']) . "</h3>";
            echo "      </a>";
            echo "      <p class='preco'>R$ " . number_format($row['preco'], 2, ',', '.') . "</p>";
            echo "  </div>";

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