<?php

$pageTitle = 'Accueil';
require_once 'templates/header.php';
require_once 'lib/recipe.php';

$recipes = getRecipes($pdo, _HOME_RECIPES_LIMIT_);
?>

<section class="row flex-lg-row-reverse align-items-center g-5 py-5">
  <div class="col-10 col-sm-8 col-lg-6 mx-auto">
    <img
      src="assets/images/logo-cuisinea.jpg"
      class="d-block mx-lg-auto img-fluid hero-logo"
      alt="Logo Cuisinea"
      width="350"
    >
  </div>
  <div class="col-lg-6">
    <span class="eyebrow">Cuisine & partage</span>
    <h1 class="display-5 fw-bold lh-1 mb-3">Des recettes à découvrir, cuisiner et partager</h1>
    <p class="lead text-muted">
      Parcourez les idées de la communauté, retrouvez les ingrédients et les étapes,
      puis créez un compte pour publier vos propres recettes.
    </p>
    <div class="d-grid gap-2 d-md-flex">
      <a href="recettes.php" class="btn btn-primary btn-lg">Explorer les recettes</a>
      <?php if (!isset($_SESSION['user'])) { ?>
        <a href="inscription.php" class="btn btn-outline-primary btn-lg">Créer un compte</a>
      <?php } ?>
    </div>
  </div>
</section>

<section class="py-4" aria-labelledby="latest-recipes">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <span class="eyebrow">Dernières publications</span>
      <h2 id="latest-recipes" class="mb-0">Recettes récentes</h2>
    </div>
    <a href="recettes.php" class="d-none d-sm-inline">Tout voir</a>
  </div>

  <div class="row">
    <?php foreach ($recipes as $recipe) {
        include 'templates/recipe_partial.php';
    } ?>
  </div>
</section>

<?php require_once 'templates/footer.php'; ?>
