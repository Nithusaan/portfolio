<!DOCTYPE html>
<html lang="fr" prefix="dc: http://purl.org/dc/terms/ foaf: http://xmlns.com/foaf/0.1/">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Portfolio Nithusaan JEYACHANDRAN | Développeur Web</title>
  <link rel="icon" type="image/x-icon" href="img/favicon.webp">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

  <script src="js/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vanta@0.5.24/dist/vanta.fog.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>

  <style>
      /* Colle ici tout le CSS de ton index.html original */
      /* :root { ... } body { ... } */
  </style>
</head>
<body>

  <div id="vanta-bg"></div>
  <div id="overlay"></div>

  <main>
    <div class="card-glass" data-tilt data-tilt-max="3" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.1">
      
      <div class="status-badge">
        <div class="status-dot"></div>
        Alternance 2025
      </div>

      <div class="content-left">
        <h1 class="name">Nithusaan Jeyachandran</h1>
        
        <div class="job-title-wrapper">
          <span>Développeur</span>
          <span class="gradient-text typewrite" data-period="2000" data-type='[ "Fullstack", "Front-end", "Créatif" ]'>
            <span class="wrap"></span>
          </span>
        </div>

        <p class="lead">
          Étudiant en <strong>BUT MMI</strong> passionné par le code et le design.<br>
          Je transforme des concepts en interfaces web modernes et performantes.
          
          <span class="rhythm-highlight">
            <i class="fa-regular fa-calendar-check" style="margin-right:6px;"></i>
            Rythme : 1 sem / 1 sem (Puis 100% entreprise de Mai à Sept 2026)
          </span>
        </p>

        <div class="btn-group">
          <a href="projets.php" class="btn btn-primary">
            Voir mes projets
          </a>
          <a href="img/CV.pdf" target="_blank" class="btn btn-glass">
            CV <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:0.8em; margin-left:4px;"></i>
          </a>
          <a href="contact.php" class="btn btn-glass">
            Me contacter
          </a>
        </div>

        <div class="social-bar">
          <a href="https://linkedin.com/in/nithusaan-jeyachandran-75695729a" target="_blank" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
          <a href="https://github.com/Nithusaan" target="_blank" class="social-icon" aria-label="GitHub"><i class="fab fa-github"></i></a>
          <a href="mailto:tonemail@exemple.com" class="social-icon" aria-label="Email"><i class="fas fa-envelope"></i></a>
        </div>
      </div>

      <div class="portrait-wrapper">
        <div class="img-glow"></div>
        <img src="img/pp.webp" alt="Nithusaan" class="portrait-img">
      </div>

    </div>
  </main>

  <script>
    // Tes scripts JS (Vanta, Typewrite, Tilt) restent ici car ils ne servent que pour l'accueil
    // ... (Colle le script JS original de index.html ici)
    document.addEventListener("DOMContentLoaded", function() {
      try {
        if (window.VANTA) {
          VANTA.FOG({
            el: "#vanta-bg",
            mouseControls: true,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.00,
            minWidth: 200.00,
            highlightColor: 0x22d3ee,
            midtoneColor: 0x3b82f6,
            lowlightColor: 0x020617,
            baseColor: 0x0f172a,
            blurFactor: 0.6,
            speed: 1.2,
            zoom: 0.8
          });
        }
      } catch (e) { console.log("Vanta fallback"); }
    });
    // ... (Suite du script Typewriter)
    var TxtType = function(el, toRotate, period) {
        this.toRotate = toRotate;
        this.el = el;
        this.loopNum = 0;
        this.period = parseInt(period, 10) || 2000;
        this.txt = '';
        this.tick();
        this.isDeleting = false;
    };
    TxtType.prototype.tick = function() {
        var i = this.loopNum % this.toRotate.length;
        var fullTxt = this.toRotate[i];
        if (this.isDeleting) {
          this.txt = fullTxt.substring(0, this.txt.length - 1);
        } else {
          this.txt = fullTxt.substring(0, this.txt.length + 1);
        }
        this.el.innerHTML = '<span class="wrap">'+this.txt+'</span>';
        var that = this;
        var delta = 150 - Math.random() * 100;
        if (this.isDeleting) { delta /= 2; }
        if (!this.isDeleting && this.txt === fullTxt) {
          delta = this.period;
          this.isDeleting = true;
        } else if (this.isDeleting && this.txt === '') {
          this.isDeleting = false;
          this.loopNum++;
          delta = 500;
        }
        setTimeout(function() { that.tick(); }, delta);
    };
    window.onload = function() {
        var elements = document.getElementsByClassName('typewrite');
        for (var i=0; i<elements.length; i++) {
            var toRotate = elements[i].getAttribute('data-type');
            var period = elements[i].getAttribute('data-period');
            if (toRotate) { new TxtType(elements[i], JSON.parse(toRotate), period); }
        }
    };
    if(typeof VanillaTilt !== "undefined"){
        VanillaTilt.init(document.querySelector(".card-glass"), { max: 3, speed: 400 });
    }
  </script>
</body>
</html>