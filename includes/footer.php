<footer class="site-footer">
    <div class="footer-top">
        <div class="footer-brand">
            <p class="footer-logo">EasyEnglish</p>
            <p><?= t('Oefen woordenlijsten, bouw toetsen en volg je voortgang in een rustige, overzichtelijke leeromgeving.') ?></p>
        </div>

        <div class="footer-links">
            <div class="footer-col">
                <h3>Product</h3>
                <a href="index.php"><?= t('Mijn lijsten') ?></a>
                <a href="toetsbouwer.php"><?= t('Toets bouwer') ?></a>
                <a href="voortgang.php"><?= t('Voortgang') ?></a>
            </div>
            <div class="footer-col">
                <h3><?= t('Openbare bibliotheek') ?></h3>
                <a href="index.php#bibliotheek"><?= t('Zoek lijsten') ?></a>
                <a href="index.php?sorteer=naam#bibliotheek"><?= t('Op naam') ?></a>
                <a href="index.php?sorteer=nieuwste#bibliotheek"><?= t('Nieuwste') ?></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 EasyEnglish. <?= t('Alle rechten voorbehouden.') ?></p>
    </div>
</footer>

</body>
</html>
