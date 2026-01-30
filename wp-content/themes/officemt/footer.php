    </main>
    <footer class="site-footer">
        <div class="site-footer-inner">
            <div class="footer-section">
                <h3><?php bloginfo('name'); ?></h3>
                <p><?php bloginfo('description'); ?></p>
            </div>
            <div class="footer-section">
                <h3>Kontakt</h3>
                <p>
                    <strong>Adresa:</strong><br>
                    Rokycanova 896/1<br>
                    415 01 Teplice
                </p>
            </div>
            <div class="footer-section">
                <h3>Komunikace</h3>
                <p>
                    <strong>Email:</strong> posta@officemt.cz<br>
                    <strong>Web:</strong> www.officemt.cz
                </p>
            </div>
        </div>
        <div class="site-footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Všechna práva vyhrazena.</p>
        </div>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>
