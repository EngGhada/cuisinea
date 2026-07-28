<?php

require_once 'lib/config.php';
require_once 'lib/pdo.php';
require_once 'lib/recipe.php';
require_once 'lib/tools.php';

$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
$recipe = $id ? getRecipeById($pdo, $id) : false;
$pageTitle = $recipe ? $recipe['title'] : 'Recette introuvable';

require_once 'templates/header.php';

if ($recipe) {
    $ingredients = linesToArray($recipe['ingredients']);
    $instructions = linesToArray($recipe['instructions']);
?>
  <article>
    <section class="row flex-lg-row-reverse align-items-center g-5 py-5">
      <div class="col-12 col-lg-6">
        <img
          src="<?= e(getRecipeImage($recipe['image'])); ?>"
          class="d-block mx-lg-auto img-fluid recipe-detail-image"
          alt="<?= e($recipe['title']); ?>"
          width="700"
          loading="eager"
        >
      </div>
      <div class="col-lg-6">
        <a href="recettes.php" class="small text-decoration-none">← Retour aux recettes</a>
        <h1 class="display-5 fw-bold lh-1 my-3"><?= e($recipe['title']); ?></h1>
        <p class="lead text-muted"><?= e($recipe['description']); ?></p>
      </div>
    </section>

    <div class="row g-5 py-4">
      <section class="col-lg-5" aria-labelledby="ingredients-title">
        <h2 id="ingredients-title">Ingrédients</h2>
        <ul class="list-group list-group-flush">
          <?php foreach ($ingredients as $ingredient) { ?>
            <li class="list-group-item px-0"><?= e($ingredient); ?></li>
          <?php } ?>
        </ul>
      </section>

      <section class="col-lg-7" aria-labelledby="instructions-title">
        <h2 id="instructions-title">Instructions</h2>
        <ol class="list-group list-group-numbered">
          <?php foreach ($instructions as $instruction) { ?>
            <li class="list-group-item"><?= e($instruction); ?></li>
          <?php } ?>
        </ol>
      </section>
    </div>
  </article>
<?php } else {
    http_response_code(404);
?>
  <section class="empty-state text-center my-5">
    <h1>Recette introuvable</h1>
    <p class="text-muted">Cette recette n’existe pas ou n’est plus disponible.</p>
    <a href="recettes.php" class="btn btn-primary">Retour au catalogue</a>
  </section>
<?php } ?>

<?php require_once 'templates/footer.php'; ?>
