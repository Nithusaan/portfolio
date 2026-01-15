<?php 
require 'data/skills-list.php'; 
?>
<!DOCTYPE html>
<html lang="fr" prefix="dc: http://purl.org/dc/terms/ foaf: http://xmlns.com/foaf/0.1/">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
  <meta name="description" content="Présentation et compétences de Nithusaan JEYACHANDRAN"/>
  
  <meta property="dc:title" content="Qui suis-je ? – Nithusaan JEYACHANDRAN" />
  <meta property="dc:creator" content="Nithusaan JEYACHANDRAN" resource="#nithusaan" />
  <meta property="dc:date" content="2025-01-01" />

  <title>Qui suis-je ? – Nithusaan JEYACHANDRAN</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/style.css"> <style>
    /* Tu peux garder ici le CSS spécifique à cette page qui n'est pas dans style.css */
    .skill-card.show { display: block; opacity: 1; transform: translateY(0); }
    .skill-card { display: none; opacity: 0; transform: translateY(20px); }
  </style>
</head>
<body>

  <div class="noise-overlay"></div>
  <div class="ambient-glow orb-1"></div>
  <div class="ambient-glow orb-2"></div>

  <?php include 'inc/header.php'; ?>

  <main class="main-content" id="main" typeof="foaf:Document" about="/qui_suis_je.php">
    
    <h1 property="dc:title">Qui suis-je ?</h1>

    <div class="text-container" property="dc:description">
      <p>
        J'ai toujours aimé tout ce qui touche à l'informatique depuis mon plus jeune âge... 
        J'ai compris que la clé de la réussite, c'est la patience...
      </p>
    </div>

    <h2 class="section-title" property="dc:title">Expérience Professionnelle</h2>
    <div class="experience-container">
      <div class="experience-card" typeof="foaf:Document" about="#exp-1">
        <h2 property="dc:title">Stage de Développement Web - AB Digital</h2>
        <h3 property="dc:date">Durée : 3 mois</h3>
        <div property="dc:description">
          <p>En tant qu'étudiant en BUT MMI, j'ai effectué un stage chez AB Digital...</p>
          <ul class="exp-list">
            <li>Développement back-end avec Symfony</li>
            <li>Travail en équipe et méthodologies professionnelles</li>
            <li>Autonomie dans la gestion de projets</li>
          </ul>
        </div>
      </div>
    </div>

    <h2 class="section-title" property="dc:title">Compétences</h2>
    <div class="filters">
      <button class="filter-btn active" data-filter="all">Tout</button>
      <button class="filter-btn" data-filter="dev">Développement</button>
      <button class="filter-btn" data-filter="crea">Création</button>
      <button class="filter-btn" data-filter="uxui">UX/UI</button>
    </div>

    <div class="skills-grid">
      <?php foreach($skillsData as $skill): ?>
          <div class="skill-card <?= $skill->type ?>" typeof="foaf:Document" about="<?= $skill->rdfId ?>">
            <img src="<?= $skill->img ?>" alt="<?= $skill->name ?>" class="skill-img" property="foaf:depiction"/>
            <div class="skill-title" property="dc:title"><?= $skill->name ?></div>
          </div>
      <?php endforeach; ?>
    </div>

    <div class="cv-section">
      <a href="img/CV.pdf" class="btn-glow" target="_blank" property="dc:hasFormat">
        <i class="fas fa-file-pdf"></i> Ouvrir mon CV
      </a>
    </div>

  </main>

  <?php include 'inc/footer.php'; ?>

  <script>
    // Script de filtrage spécifique à cette page
    const filterBtns = document.querySelectorAll('.filter-btn');
    const skillCards = document.querySelectorAll('.skill-card');

    function filterSkills(category) {
      skillCards.forEach(card => {
        if(category === 'all' || card.classList.contains(category)) {
          card.classList.add('show');
        } else {
          card.classList.remove('show');
        }
      });
    }

    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filterSkills(btn.dataset.filter);
      });
    });

    // Init
    filterSkills('all');
  </script>