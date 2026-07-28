<article class="col-md-6 col-lg-4 my-3 d-flex">
  <div class="card recipe-card w-100 shadow-sm">
    <img
      src="<?= e(getRecipeImage($recipe['image'])); ?>"
      class="card-img-top"
      alt="<?= e($recipe['title']); ?>"
      loading="lazy"
    >
    <div class="card-body d-flex flex-column">
      <h2 class="h5 card-title"><?= e($recipe['title']); ?></h2>
      <p class="card-text text-muted flex-grow-1"><?= e($recipe['description']); ?></p>
      <a href="recette.php?id=<?= (int) $recipe['id']; ?>" class="btn btn-primary align-self-start">
        Voir la recette
      </a>
    </div>
  </div>
</article>
