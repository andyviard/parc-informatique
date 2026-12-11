<?php
// Détection automatique de la page active
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="main-nav">
  <button class="mobile-toggle" aria-label="Menu mobile">☰</button>
  <ul class="nav-menu">
    <li class="nav-item">
      <a href="index.php" class="nav-link <?= ($currentPage == 'index.php') ? 'active' : ''; ?>">Accueil</a>
    </li>
    <li class="nav-item">
      <a href="about.php" class="nav-link <?= ($currentPage == 'about.php') ? 'active' : ''; ?>">À propos</a>
    </li>
    <li class="nav-item">
      <a href="#services" class="nav-link">Services</a>
    </li>
    <li class="nav-item">
      <a href="#contact" class="btn btn-primary">Contact</a>
    </li>
  </ul>
</nav>