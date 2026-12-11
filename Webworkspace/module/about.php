<?php 
include 'footer.php';
include 'navigation.php';
include 'header.php';
?>

<main>
  <!-- En-tête de la page -->
  <section class="page-header">
    <div class="container">
      <h1 class="page-title">À Propos de Nous</h1>
      <ul class="breadcrumb">
        <li><a href="index.php">Accueil</a></li>
        <li>/</li>
        <li>À propos</li>
      </ul>
    </div>
  </section>

  <!-- Section Présentation -->
  <section class="about-section">
    <div class="container">
      <div class="about-grid">
        <div class="about-content">
          <h2>Notre Histoire & Notre Mission</h2>
          <p>Nous sommes une équipe passionnée par la création d'expériences web modernes, intuitives et performantes.</p>
          <p>Depuis notre création, nous accompagnons les entreprises et créateurs dans la concrétisation de leurs idées numériques.</p>

          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-number">150+</div>
              <div class="stat-label">Projets Réalisés</div>
            </div>
            <div class="stat-card">
              <div class="stat-number">98%</div>
              <div class="stat-label">Clients Satisfaits</div>
            </div>
          </div>
        </div>

        <div>
          <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Notre équipe" class="about-img">
        </div>
      </div>
    </div>
  </section>

  <!-- Section Équipe -->
  <section class="team-section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">L'Équipe</h2>
        <p class="section-subtitle">Les personnes derrière le projet</p>
      </div>

      <div class="cards-grid">
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80" alt="Sophie">
          <div class="team-info">
            <h3 class="team-name">Sophie Martin</h3>
            <p class="team-role">Directrice Artistique</p>
          </div>
        </div>
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80" alt="Lucas">
          <div class="team-info">
            <h3 class="team-name">Lucas Bernard</h3>
            <p class="team-role">Développeur Lead PHP</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
