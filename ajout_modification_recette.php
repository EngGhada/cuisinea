<?php

require_once 'lib/session.php';
require_once 'lib/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'lib/pdo.php';
require_once 'lib/tools.php';
require_once 'lib/recipe.php';
require_once 'lib/category.php';

$errors = [];
$messages = [];
$recipe = [
    'title' => trim($_POST['title'] ?? ''),
    'description' => trim($_POST['description'] ?? ''),
    'ingredients' => trim($_POST['ingredients'] ?? ''),
    'instructions' => trim($_POST['instructions'] ?? ''),
    'category_id' => (int) ($_POST['category'] ?? 0),
];
$categories = getCategories($pdo);
$validCategoryIds = array_map(
    static fn (array $category): int => (int) $category['id'],
    $categories
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'La session du formulaire a expiré. Merci de réessayer.';
    }

    foreach (['title', 'description', 'ingredients', 'instructions'] as $field) {
        if ($recipe[$field] === '') {
            $errors[] = 'Tous les champs texte sont obligatoires.';
            break;
        }
    }

    if (!in_array($recipe['category_id'], $validCategoryIds, true)) {
        $errors[] = 'Veuillez sélectionner une catégorie valide.';
    }

    $fileName = null;
    $uploadedFile = $_FILES['file'] ?? null;

    if ($uploadedFile && $uploadedFile['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($uploadedFile['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'L’image n’a pas pu être téléversée.';
        } elseif ($uploadedFile['size'] > _MAX_RECIPE_IMAGE_SIZE_) {
            $errors[] = 'L’image ne doit pas dépasser 5 Mo.';
        } elseif (!is_uploaded_file($uploadedFile['tmp_name'])) {
            $errors[] = 'Le fichier envoyé n’est pas valide.';
        } else {
            $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($uploadedFile['tmp_name']);
            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            if (!isset($allowedMimeTypes[$mimeType]) || getimagesize($uploadedFile['tmp_name']) === false) {
                $errors[] = 'Formats autorisés : JPEG, PNG ou WebP.';
            } else {
                $fileName = bin2hex(random_bytes(16)) . '.' . $allowedMimeTypes[$mimeType];
            }
        }
    }

    if (!$errors && $fileName !== null) {
        $destination = _RECIPES_IMG_PATH_ . $fileName;

        if (!move_uploaded_file($uploadedFile['tmp_name'], $destination)) {
            $errors[] = 'L’image n’a pas pu être enregistrée sur le serveur.';
        }
    }

    if (!$errors) {
        $saved = saveRecipe(
            $pdo,
            $recipe['category_id'],
            $recipe['title'],
            $recipe['description'],
            $recipe['ingredients'],
            $recipe['instructions'],
            $fileName
        );

        if ($saved) {
            $messages[] = 'La recette a bien été publiée.';
            $recipe = [
                'title' => '',
                'description' => '',
                'ingredients' => '',
                'instructions' => '',
                'category_id' => 0,
            ];
        } else {
            $errors[] = 'La recette n’a pas pu être enregistrée.';
        }
    }
}

$pageTitle = 'Ajouter une recette';
require_once 'templates/header.php';
?>

<section class="form-panel mx-auto my-5">
  <span class="eyebrow">Contribution</span>
  <h1>Ajouter une recette</h1>
  <p class="text-muted">Décrivez votre recette, une étape ou un ingrédient par ligne.</p>

  <?php foreach ($messages as $message) { ?>
    <div class="alert alert-success" role="alert"><?= e($message); ?></div>
  <?php } ?>

  <?php foreach ($errors as $error) { ?>
    <div class="alert alert-danger" role="alert"><?= e($error); ?></div>
  <?php } ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= _MAX_RECIPE_IMAGE_SIZE_; ?>">

    <div class="mb-3">
      <label for="title" class="form-label">Titre</label>
      <input type="text" name="title" id="title" class="form-control" value="<?= e($recipe['title']); ?>" required>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" id="description" rows="4" class="form-control" required><?= e($recipe['description']); ?></textarea>
    </div>

    <div class="mb-3">
      <label for="ingredients" class="form-label">Ingrédients</label>
      <textarea name="ingredients" id="ingredients" rows="6" class="form-control" required><?= e($recipe['ingredients']); ?></textarea>
      <div class="form-text">Saisissez un ingrédient par ligne.</div>
    </div>

    <div class="mb-3">
      <label for="instructions" class="form-label">Instructions</label>
      <textarea name="instructions" id="instructions" rows="7" class="form-control" required><?= e($recipe['instructions']); ?></textarea>
      <div class="form-text">Saisissez une étape par ligne.</div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="category" class="form-label">Catégorie</label>
        <select name="category" id="category" class="form-select" required>
          <option value="">Choisir une catégorie</option>
          <?php foreach ($categories as $category) { ?>
            <option
              value="<?= (int) $category['id']; ?>"
              <?= $recipe['category_id'] === (int) $category['id'] ? 'selected' : ''; ?>
            ><?= e($category['name']); ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="col-md-6 mb-4">
        <label for="file" class="form-label">Image facultative</label>
        <input
          type="file"
          name="file"
          id="file"
          class="form-control"
          accept="image/jpeg,image/png,image/webp"
        >
        <div class="form-text">JPEG, PNG ou WebP — 5 Mo maximum.</div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Publier la recette</button>
  </form>
</section>

<?php require_once 'templates/footer.php'; ?>
