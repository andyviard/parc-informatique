<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Site Web</title>
  <!-- Inclusion de votre fichier CSS -->
  <link rel="stylesheet" href="style-v2.css">
</head>
<body>

<header class="site-header">
  <div class="top-bar">
    <div class="container">
      <div class="top-bar-info">
        <span>📧 contact@monsite.fr</span>
        <span>📞 +33 1 23 45 67 89</span>
      </div>
      <div>
        <span>Bienvenue sur notre site</span>
      </div>
    </div>
  </div>

  <div class="header-main">
    <div class="container">
      <a href="index.php" class="site-logo">Mon<span>Site</span></a>
      
      <!-- Inclusion de la navigation ici -->
      <?php include 'navigation.php'; ?>
    </div>
  </div>
</header>