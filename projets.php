<?php 
// 1. Récupération des données
require 'data/projects-list.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
  <title>Projets – Nithusaan JEYACHANDRAN</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
      /* Colle ici le CSS de ton fichier projets.html */
      /* ... */
  </style>
</head>
<body>

  <div class="noise-overlay"></div>
  <div class="ambient-glow orb-1"></div>
  <div class="ambient-glow orb-2"></div>

  <?php include 'inc/header.php'; ?>

  <section class="hero">
    <h1>Mes Projets<br><span>Créatifs & Techniques</span></h1>
    <p>Une collection de travaux réalisés avec passion...</p>
    
    <div class="filters">
      <button class="filter-btn active" data-filter="all">Tout</button>
      <button class="filter-btn" data-filter="dev">Développement</button>
      <button class="filter-btn" data-filter="crea">Design</button>
      <button class="filter-btn" data-filter="uxui">UX/UI</button>
    </div>
  </section>

  <div class="grid" id="projects-grid">
    <?php foreach($projectsData as $p): ?>
        <div class="card" data-cat="<?= $p->cat ?>" onclick='openModal(<?= json_encode($p) ?>)'>
            <div class="card-inner">
              <span class="card-cat-badge"><?= $p->getCategoryLabel() ?></span>
              <div class="card-img-holder">
                <img src="<?= $p->img ?>" alt="<?= $p->title ?>" loading="lazy">
              </div>
              <div class="card-content">
                <div>
                  <h3><?= $p->title ?></h3>
                  <p><?= $p->desc ?></p>
                </div>
                <div class="card-footer">
                  <span class="card-tech">
                      <?= !empty($p->lang) ? explode(',', $p->lang)[0] : explode(',', $p->soft)[0] ?>
                  </span>
                  <div class="card-arrow"><i class="fas fa-arrow-right"></i></div>
                </div>
              </div>
            </div>
        </div>
    <?php endforeach; ?>
  </div>

  <div class="modal-overlay" id="modal">
    <div class="modal-content">
      <button class="close-btn"><i class="fas fa-times"></i></button>
      <div class="modal-header-img">
        <img src="" id="modal-img" alt="Projet Cover">
      </div>
      <div class="modal-body">
        <h2 id="modal-title">Titre Projet</h2>
        <div class="modal-meta">
          <span><i class="far fa-clock"></i> <span id="modal-duration">Durée</span></span>
          <span style="margin: 0 10px;">•</span>
          <span id="modal-cat">Catégorie</span>
        </div>
        <p id="modal-desc" class="modal-desc">Description...</p>
        <div class="tech-stack" id="modal-tech"></div>
      </div>
    </div>
  </div>

  <?php include 'inc/footer.php'; ?>

  <script>
    // LOGIQUE DE FILTRAGE JS (Adaptée pour le PHP)
    // Au lieu de créer le HTML, on cache/montre les éléments existants
    
    const cards = document.querySelectorAll('.card');
    const filterBtns = document.querySelectorAll('.filter-btn');

    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Gestion des classes actives boutons
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        const filter = btn.dataset.filter;
        
        cards.forEach(card => {
            if(filter === 'all' || card.dataset.cat === filter) {
                card.style.display = 'block';
                // Petite animation d'apparition
                setTimeout(() => { card.style.opacity = '1'; card.style.transform = 'translateY(0)'; }, 50);
            } else {
                card.style.display = 'none';
            }
        });
      });
    });

    // LOGIQUE MODALE
    const modal = document.getElementById('modal');
    const closeBtn = document.querySelector('.close-btn');

    // La fonction reçoit maintenant l'objet JSON envoyé par PHP dans le onclick
    function openModal(data) {
      document.getElementById('modal-img').src = data.img;
      document.getElementById('modal-title').textContent = data.title;
      document.getElementById('modal-duration').textContent = data.duration;
      document.getElementById('modal-cat').textContent = data.cat.toUpperCase();
      document.getElementById('modal-desc').textContent = data.desc;
      
      const stackContainer = document.getElementById('modal-tech');
      stackContainer.innerHTML = '';
      
      // On combine soft et lang
      let items = [];
      if(data.soft) items = items.concat(data.soft.split(','));
      if(data.lang) items = items.concat(data.lang.split(','));

      items.forEach(i => {
        if(i.trim() !== "") {
          const span = document.createElement('span');
          span.className = 'tech-badge'; 
          span.textContent = i.trim();
          stackContainer.appendChild(span);
        }
      });

      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if(e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if(e.key === 'Escape') closeModal(); });

    // (Reste du JS pour l'effet de souris...)
     if (window.matchMedia("(min-width: 769px)").matches) {
      document.getElementById('projects-grid').addEventListener('mousemove', e => {
        for(const card of cards) {
          const rect = card.getBoundingClientRect();
          card.style.setProperty("--mouse-x", `${e.clientX - rect.left}px`);
          card.style.setProperty("--mouse-y", `${e.clientY - rect.top}px`);
        }
      });
    }
  </script>