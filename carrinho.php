<?php
// Inclui o cabeçalho (que já tem o db.php e o main.js)
include 'includes/header.php';
?>

<div class="cart-page">
    <h1>Meu Carrinho</h1>

    <div id="cart-items-container">
        <p>Carregando seu carrinho...</p>
    </div>

    <div class="cart-summary">
        <h3>Total: <span id="cart-total">R$ 0,00</span></h3>
        
        <button class="btn-checkout" onclick="checkoutToInstagram()">
            Finalizar Pedido (via Instagram)
        </button>

        </div>
</div>

<?php
// Inclui o rodapé
include 'includes/footer.php';
?>