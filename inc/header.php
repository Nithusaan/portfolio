<?php
// On détecte la page actuelle pour la classe "active"
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header id="header">
    <a href="index.php" class="logo"><img src="img/monogrammefinalblanc_nithusaan.webp" alt="Nithusaan Logo"/></a>
    
    <nav class="nav-desktop">
      <a href="qui_suis_je.php" class="<?= $current_page == 'qui_suis_je.php' ? 'active' : '' ?>">Qui suis-je ?</a>
      <a href="projets.php" class="<?= $current_page == 'projets.php' ? 'active' : '' ?>">Projets</a>
      <a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact</a>
    </nav>

    <div class="burger-menu" id="burger-toggle">
      <span></span><span></span><span></span>
    </div>

    <nav class="nav-mobile" id="mobile-nav">
      <a href="qui_suis_je.php">Qui suis-je ?</a>
      <a href="projets.php">Projets</a>
      <a href="contact.php">Contact</a>
    </nav>
</header>
<style>
    .nav-desktop a.active { color: #fff; border-bottom: 2px solid var(--accent-primary); }
</style>