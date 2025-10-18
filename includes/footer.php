</main> <!-- Fecha o .container aberto no header -->

<footer class="footer-container">
    <div class="footer-content">
        <!-- Seção de Newsletter -->
        <div class="footer-newsletter">
            <h3>Cadastre-se e receba novidades</h3>
            <form class="newsletter-form">
                <input type="email" placeholder="Seu e-mail">
                <button type="submit">Eu Quero!</button>
            </form>
        </div>

        <!-- Seções de Links -->
        <div class="footer-links">
            <div class="footer-column">
                <h4>Institucional</h4>
                <a href="#">Sobre a Loja</a>
                <a href="#">Política de Privacidade</a>
                <a href="#">Termos de Uso</a>
            </div>
            <div class="footer-column">
                <h4>Atendimento</h4>
                <a href="https://wa.me/5532999999999" target="_blank">
                    <i class="ph-fill ph-whatsapp-logo"></i> (32) 99999-9999
                </a>
                <a href="mailto:contato@lgseveen.com">
                    <i class="ph-fill ph-envelope"></i> contato@lgseveen.com
                </a>
                <span>Seg. à Sex. das 9h às 18h</span>
            </div>
             <div class="footer-column">
                <h4>Formas de Pagamento</h4>
                <div class="payment-icons">
                    <!-- Use SVGs ou imagens para os ícones -->
                    <i class="ph-fill ph-qr-code" title="PIX"></i>
                    <i class="ph-fill ph-credit-card" title="Cartão de Crédito"></i>
                </div>
                 <h4>Segurança</h4>
                 <div class="security-icons">
                    <!-- Use SVGs ou imagens -->
                     <span>SITE SEGURO</span>
                 </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>LG SEVEEN &copy; <?php echo date('Y'); ?>. Todos os direitos reservados.</p>
    </div>
</footer>

<!-- Script para o menu mobile -->
<script>
    document.getElementById('menu-toggle').addEventListener('click', function() {
        document.getElementById('categories-bar').classList.toggle('active');
    });
</script>

</body>
</html>