<?php

require_once __DIR__ . '/../lib/session.php';
require_once __DIR__ . '/../lib/config.php';
require_once __DIR__ . '/../lib/pdo.php';
require_once __DIR__ . '/../lib/tools.php';

$currentPage = basename($_SERVER['SCRIPT_NAME']);
$pageTitle = isset($pageTitle) ? $pageTitle . ' · Cuisinea' : 'Cuisinea';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Cuisinea, une application de partage de recettes de cuisine.">
  <title><?= e($pageTitle); ?></title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD"
    crossorigin="anonymous"
  >
  <link rel="stylesheet" href="assets/css/override-bootstrap.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
    crossorigin="anonymous"
    defer
  ></script>
</head>
<body>
  <div class="container">
    <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between py-3 mb-4 border-bottom">
      <a href="index.php" class="d-flex align-items-center mb-3 mb-lg-0 text-dark text-decoration-none">
        <img src="assets/images/logo-cuisinea-horizontal.jpg" alt="Cuisinea" width="230">
      </a>

      <nav aria-label="Navigation principale">
        <ul class="nav nav-pills justify-content-center">
          <?php foreach ($mainMenu as $url => $label) { ?>
            <li class="nav-item">
              <a
                href="<?= e($url); ?>"
                class="nav-link <?= $currentPage === $url ? 'active' : ''; ?>"
                <?= $currentPage === $url ? 'aria-current="page"' : ''; ?>
              ><?= e($label); ?></a>
            </li>
          <?php } ?>
          <?php if (isset($_SESSION['user'])) { ?>
            <li class="nav-item">
              <a
                href="ajout_modification_recette.php"
                class="nav-link <?= $currentPage === 'ajout_modification_recette.php' ? 'active' : ''; ?>"
              >Ajouter une recette</a>
            </li>
          <?php } ?>
        </ul>
      </nav>

      <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
        <?php if (!isset($_SESSION['user'])) { ?>
          <a href="login.php" class="btn btn-outline-primary">Connexion</a>
          <a href="inscription.php" class="btn btn-primary">Inscription</a>
        <?php } else { ?>
          <span class="small text-muted d-none d-xl-inline"><?= e($_SESSION['user']['email']); ?></span>
          <form method="post" action="logout.php" class="m-0">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
            <button type="submit" class="btn btn-outline-primary">Déconnexion</button>
          </form>
        <?php } ?>
      </div>
    </header>

    <main>
