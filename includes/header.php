<?php
// Inclui o db.php no header para que todas as páginas o tenham
include 'db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LG SEVEEN Store</title>
    
    <!-- Novo CSS reescrito -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Nosso JS do carrinho continua o mesmo -->
    <script src="assets/js/main.js" defer></script>
    
    <!-- Ícones (usaremos uma biblioteca popular, a Phosphor Icons) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>

<header class="header-container">
    
    <!-- PARTE 1: Barra Superior (Topbar) -->
    <div class="topbar">
        <div class="topbar-social">
            <a href="https://www.instagram.com/seu_usuario" target="_blank" title="Instagram">
                <i class="ph-fill ph-instagram-logo"></i>
            </a>
            <a href="https://wa.me/5532999999999" target="_blank" title="WhatsApp">
                <i class="ph-fill ph-whatsapp-logo"></i>
            </a>
        </div>
        <div class="topbar-promo">
            <span>FRETE GRÁTIS ACIMA DE R$299</span>
        </div>
        <div class="topbar-links">
             <!-- <a href="#">Minha Conta</a> -->
        </div>
    </div>

    <!-- PARTE 2: Barra Principal de Navegação -->
    <nav class="main-nav">
        <a href="index.php" class="logo">
            <!-- Coloque sua logo aqui. Pode ser um texto ou uma tag <img> -->
            LG SEVEEN
        </a>

        <div class="search-bar">
            <input type="text" placeholder="Buscar produtos...">
            <button type="submit" title="Buscar"><i class="ph-bold ph-magnifying-glass"></i></button>
        </div>
        
        <div class="nav-actions">
            <a href="carrinho.php" class="cart-icon" title="Meu Carrinho">
                <i class="ph-bold ph-shopping-bag-open"></i>
                <span id="cart-counter">0</span>
            </a>
            <button class="menu-toggle" id="menu-toggle" title="Abrir Menu">
                 <i class="ph-bold ph-list"></i>
            </button>
        </div>
    </nav>
    
    <!-- PARTE 3: Barra de Categorias (Dinâmica) -->
    <div class="categories-bar" id="categories-bar">
        <div class="categories-nav">
            <a href="index.php">Início</a>
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM categorias ORDER BY nome");
                while ($row = $stmt->fetch()) {
                    echo "<a href='categoria.php?id={$row['id']}'>" . htmlspecialchars($row['nome']) . "</a>";
                }
            } catch (PDOException $e) {
                // Silencioso em caso de erro
            }
            ?>
        </div>
    </div>
</header>

<!-- Início do container principal -->
<main class="container">