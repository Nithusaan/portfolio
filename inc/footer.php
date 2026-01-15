<footer>
    <div class="footer-content">
      <div class="social-container-footer">
        <a class="social-card-footer" href="https://fr.linkedin.com/in/nithusaan-jeyachandran-75695729a" target="_blank">
          <i class="fab fa-linkedin-in"></i> LinkedIn
        </a>
        <a class="social-card-footer" href="https://github.com/Nithusaan" target="_blank">
          <i class="fab fa-github"></i> GitHub
        </a>
      </div>
      <div class="footer-bottom">
        <span>Nithusaan JEYACHANDRAN © <?= date("Y") ?> – Tous droits réservés</span>
      </div>
    </div>
  </footer>

  <script>
    // Logique du Burger Menu commune à toutes les pages
    const burgerToggle = document.getElementById('burger-toggle');
    const mobileNav = document.getElementById('mobile-nav');
    if(burgerToggle){
        burgerToggle.addEventListener('click', () => {
        burgerToggle.classList.toggle('active');
        mobileNav.classList.toggle('active');
        document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
        });
    }
    window.addEventListener('scroll', () => {
      const h = document.getElementById('header');
      if(h) h.classList.toggle('scrolled', window.scrollY > 20);
    });
  </script>
</body>
</html>