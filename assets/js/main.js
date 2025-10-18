// Garante que o script rode apenas depois que a página carregar
document.addEventListener("DOMContentLoaded", () => {
    // Atualiza o contador do carrinho assim que a página carrega
    updateCartCounter();

    // Se estivermos na página do carrinho, renderiza os itens
    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
});

/**
 * Pega o carrinho atual do localStorage.
 * Retorna um array de produtos (ou um array vazio).
 */
function getCart() {
    return JSON.parse(localStorage.getItem('lojaSeveenCart')) || [];
}

/**
 * Salva o carrinho no localStorage.
 * @param {Array} cart - O array de produtos do carrinho.
 */
function saveCart(cart) {
    localStorage.setItem('lojaSeveenCart', JSON.stringify(cart));
}

/**
 * Adiciona um produto ao carrinho.
 * Esta função será chamada pelo botão "Adicionar ao Carrinho".
 */
function addToCart(id, nome, preco, imagem) {
    let cart = getCart();

    // Limpa o preço de qualquer formatação (ex: "R$ 99,90")
    // Converte para um número
    const precoNumerico = parseFloat(String(preco).replace("R$", "").replace(",", "."));

    // Verifica se o item já está no carrinho
    let itemInCart = cart.find(item => item.id === id);

    if (itemInCart) {
        // Se já existe, apenas incrementa a quantidade
        itemInCart.quantidade++;
    } else {
        // Se é novo, adiciona ao carrinho
        cart.push({
            id: id,
            nome: nome,
            preco: precoNumerico,
            imagem: imagem,
            quantidade: 1
        });
    }

    // Salva o carrinho atualizado
    saveCart(cart);

    // Atualiza o contador na tela
    updateCartCounter();

    // Dá um feedback visual para o usuário
    alert('"' + nome + '" foi adicionado ao seu carrinho!');
}

/**
 * Atualiza o número de itens no ícone do carrinho (no header).
 */
function updateCartCounter() {
    let cart = getCart();
    let totalItems = 0;
    
    // Soma a *quantidade* de cada item, não apenas o número de itens
    cart.forEach(item => {
        totalItems += item.quantidade;
    });

    const counterElement = document.getElementById('cart-counter');
    if (counterElement) {
        if (totalItems > 0) {
            counterElement.textContent = totalItems;
            counterElement.style.display = 'flex';
        } else {
            counterElement.style.display = 'none';
        }
    }
}

/**
 * Constrói o HTML para a página do carrinho (carrinho.php).
 */
function renderCartPage() {
    let cart = getCart();
    let container = document.getElementById('cart-items-container');
    let totalElement = document.getElementById('cart-total');
    
    if (!container) return; // Sai se não estiver na página certa

    if (cart.length === 0) {
        container.innerHTML = "<p>Seu carrinho está vazio.</p>";
        totalElement.textContent = "R$ 0,00";
        return;
    }

    let html = '';
    let precoTotal = 0;

    cart.forEach(item => {
        let subtotal = item.preco * item.quantidade;
        precoTotal += subtotal;

        html += `
            <div class="cart-item">
                <img src="uploads/${item.imagem}" alt="${item.nome}">
                <div class="item-info">
                    <h4>${item.nome}</h4>
                    <p>Preço: R$ ${item.preco.toFixed(2).replace('.', ',')}</p>
                    <p>Qtd: ${item.quantidade}</p>
                </div>
                <div class="item-total">
                    <p>R$ ${subtotal.toFixed(2).replace('.', ',')}</p>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    totalElement.textContent = `R$ ${precoTotal.toFixed(2).replace('.', ',')}`;
}

/**
 * Gera a mensagem de texto final para o pedido.
 */
function generateOrderMessage() {
    let cart = getCart();
    if (cart.length === 0) return null;

    let message = "Olá, LG SEVEEN! 👋\n\nGostaria de finalizar o meu pedido:\n\n";
    let precoTotal = 0;

    cart.forEach(item => {
        let subtotal = item.preco * item.quantidade;
        precoTotal += subtotal;
        
        message += `*Produto:* ${item.nome}\n`;
        message += `*Qtd:* ${item.quantidade}\n`;
        message += `*Subtotal:* R$ ${subtotal.toFixed(2).replace('.', ',')}\n`;
        message += "--------------------\n";
    });

    message += `\n*TOTAL DO PEDIDO: R$ ${precoTotal.toFixed(2).replace('.', ',')}*\n\n`;
    message += "Aguardo as instruções para pagamento.";
    
    return message;
}

/**
 * Ação de Checkout para o INSTAGRAM.
 * (O método com "Copiar e Colar")
 */
function checkoutToInstagram() {
    const message = generateOrderMessage();
    if (!message) {
        alert("Seu carrinho está vazio!");
        return;
    }

    // O NOME DE USUÁRIO DA SUA LOJA NO INSTAGRAM
    const instagramUsername = "lg_seveen"; // <--- TROQUE AQUI

    // Tenta copiar a mensagem para a área de transferência
    navigator.clipboard.writeText(message).then(() => {
        // Sucesso!
        alert("Pedido copiado para a Área de Transferência!\n\nVamos te redirecionar para o Instagram. Por favor, COLE a mensagem na nossa DM.");
        // Redireciona para a página de DM do Instagram
        window.location.href = `https://www.instagram.com/${instagramUsername}/`;
    }).catch(err => {
        // Falha (pode acontecer em navegadores antigos ou http)
        alert("Erro ao copiar pedido. Por favor, tente novamente ou use um navegador moderno.");
        console.error("Falha ao copiar: ", err);
    });
}


// --- ALTERNATIVA: CHECKOUT PARA O WHATSAPP ---
// (Muito mais direto e recomendado)
function checkoutToWhatsApp() {
    const message = generateOrderMessage();
    if (!message) {
        alert("Seu carrinho está vazio!");
        return;
    }

    // SEU NÚMERO DE WHATSAPP com código do país (55 para Brasil)
    const whatsappNumber = "5532999999999"; // <--- TROQUE AQUI

    // Codifica a mensagem para uma URL
    const encodedMessage = encodeURIComponent(message);
    
    // Redireciona para a API do WhatsApp
    window.location.href = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
}
