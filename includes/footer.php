    </main>

    <footer class="site-footer">
      <div class="container footer-grid">
        <div>
          <div class="footer-brand">
            <span class="brand-mark">N</span>
            <div>
              <strong><?= e(app_name()) ?></strong>
              <p>Qabul, yo‘nalishlar va boshqaruvni bir joyga jamlagan tezkor platforma.</p>
            </div>
          </div>
        </div>

        <div>
          <h3>Asosiy sahifalar</h3>
          <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
          <a href="<?= e(url('programs.php')) ?>">Yo‘nalishlar</a>
          <a href="<?= e(url('about.php')) ?>">Biz haqimizda</a>
          <a href="<?= e(url('contact.php')) ?>">Bog‘lanish</a>
        </div>

        <div>
          <h3>Aloqa</h3>
          <p>Samarqand shahri</p>
          <a href="tel:+998901234567">+998 90 123 45 67</a>
          <a href="mailto:info@nkollej.uz">info@nkollej.uz</a>
        </div>
      </div>

      <div class="container footer-bottom">
        <span>&copy; <span data-year></span> <?= e(app_name()) ?>. Barcha huquqlar himoyalangan.</span>
        <span>PHP, MySQL va optimallashtirilgan frontend asosida ishlaydi.</span>
      </div>
    </footer>
  </div>

  <script src="<?= e(asset_url('js/main.js')) ?>" defer></script>
</body>
</html>
