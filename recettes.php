<?php

$pageTitle = 'Toutes les recettes';
require_once 'templates/header.php';
require_once 'lib/recipe.php';

$recipes = getRecipes($pdo);
?>

<section class="py-5">
  <span class="eyebrow">Catalogue</span>
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
      <h1 class="mb-2">Toutes les recettes</h1>
      <p class="lead text-muted mb-0">Choisissez une recette et suivez ses ingrédients et instructions.</p>
    </div>
    <?php if (isset($_SESSION['user'])) { ?>
      <a href="ajout_modification_recette.php" class="btn btn-primary">Ajouter une recette</a>
    <?php } ?>
  </div>

  <?php if ($recipes) { ?>
    <div class="row">
      <?php foreach ($recipes as $recipe) {
          include 'templates/recipe_partial.php';
      } ?>
    </div>
  <?php } else { ?>
    <div class="empty-state text-center">
      <h2 class="h4">Aucune recette pour le moment</h2>
      <p class="text-muted">La première recette publiée apparaîtra ici.</p>
    </div>
  <?php } ?>
</section>

<?php require_once 'templates/footer.php'; ?>
