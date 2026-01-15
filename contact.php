<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
  <title>Me contacter – Nithusaan JEYACHANDRAN</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="noise-overlay"></div>
  <div class="ambient-glow orb-1"></div>
  <div class="ambient-glow orb-2"></div>

  <?php include 'inc/header.php'; ?>

  <main class="main-content" id="main">
    
    <h1>Me Contacter</h1>

    <div class="contact-grid">
      <div class="contact-card">
        <h2>Mes réseaux sociaux</h2>
        <p class="description-text">Retrouvez-moi sur mes réseaux...</p>
        
        <a class="social-btn" href="https://fr.linkedin.com/in/nithusaan-jeyachandran-75695729a" target="_blank">
          <i class="fab fa-linkedin-in"></i> LinkedIn
        </a>
        <a class="social-btn" href="https://github.com/Nithusaan" target="_blank">
          <i class="fab fa-github"></i> GitHub
        </a>
        
        <div class="direct-contact">
          <p><i class="fas fa-envelope"></i> <a href="mailto:nithusaan0809@gmail.com">nithusaan0809@gmail.com</a></p>
          <p><i class="fas fa-phone"></i> +33 7 67 82 72 08</p>
        </div>
      </div>

      <div class="contact-card">
        <h2>Envoyer un message</h2>
        <form action="https://formspree.io/f/mrbkoywo" method="POST">
          <label for="name">Votre Nom</label>
          <input type="text" id="name" name="name" required placeholder="John Doe"/>

          <label for="email">Votre Email</label>
          <input type="email" id="email" name="_replyto" required placeholder="john@example.com"/>

          <label for="message">Votre Message</label>
          <textarea id="message" name="message" rows="5" required placeholder="Bonjour..."></textarea>

          <button type="submit">Envoyer le message <i class="fas fa-paper-plane"></i></button>
        </form>
      </div>
    </div>

  </main>

  <?php include 'inc/footer.php'; ?>