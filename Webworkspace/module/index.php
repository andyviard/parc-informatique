<?php 
include 'footer.php';
include 'navigation.php';
include 'header.php';
?>

<main>
  <!-- Hero Banner -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1 class="hero-title">Créez des projets web d'exception</h1>
        <p class="hero-subtitle">Une solution complète et rapide pour développer votre présence en ligne.</p>
        <div class="hero-actions">
          <a href="about.php" class="btn btn-primary">En savoir plus</a>
          <a href="#services" class="btn btn-secondary">Découvrir nos services</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Grille de Services -->
  <section id="services" class="features-section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Nos Prestations</h2>
        <p class="section-subtitle">Découvrez ce que nous pouvons faire pour votre entreprise</p>
      </div>

      <div class="cards-grid">
        <div class="card">
          <div class="card-icon">⚡</div>
          <h3 class="card-title">Performance</h3>
          <p class="card-text">Sites optimisés pour un chargement ultra-rapide et un meilleur référencement SEO.</p>
        </div>
        <div class="card">
          <div class="card-icon">📱</div>
          <h3 class="card-title">Design Responsive</h3>
          <p class="card-text">Interface parfaitement adaptée à tous les écrans (mobiles, tablettes, PC).</p>
        </div>
        <div class="card">
          <div class="card-icon">🔒</div>
          <h3 class="card-title">Sécurité & Fiabilité</h3>
          <p class="card-text">Code propre et sécurisé respectant les meilleures pratiques PHP & CSS.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Banner d'action -->
  <div class="container">
    <section class="cta-banner">
      <h2>Prêt à lancer votre projet ?</h2>
      <p>Contactez-nous dès aujourd'hui pour obtenir un devis gratuit et personnalisé.</p>
      <a href="#contact" class="btn btn-white">Demander un devis</a>
    </section>
  </div>
</main>
