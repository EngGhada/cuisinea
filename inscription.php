<?php

require_once 'lib/session.php';
require_once 'lib/config.php';
require_once 'lib/pdo.php';
require_once 'lib/user.php';
require_once 'lib/tools.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$messages = [];
$form = [
    'first_name' => trim($_POST['first_name'] ?? ''),
    'last_name' => trim($_POST['last_name'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'La session du formulaire a expiré. Merci de réessayer.';
    }

    if ($form['first_name'] === '' || $form['last_name'] === '') {
        $errors[] = 'Le prénom et le nom sont obligatoires.';
    }

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Veuillez saisir une adresse email valide.';
    } elseif (emailExists($pdo, $form['email'])) {
        $errors[] = 'Un compte existe déjà avec cette adresse email.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (!$errors) {
        try {
            addUser(
                $pdo,
                $form['first_name'],
                $form['last_name'],
                $form['email'],
                $password
            );
            $messages[] = 'Votre compte a bien été créé. Vous pouvez maintenant vous connecter.';
            $form = ['first_name' => '', 'last_name' => '', 'email' => ''];
        } catch (PDOException) {
            $errors[] = 'L’inscription n’a pas pu être finalisée. Merci de réessayer.';
        }
    }
}

$pageTitle = 'Inscription';
require_once 'templates/header.php';
?>

<section class="auth-panel mx-auto my-5">
  <span class="eyebrow">Rejoindre Cuisinea</span>
  <h1>Créer un compte</h1>
  <p class="text-muted">Un compte vous permet de publier vos propres recettes.</p>

  <?php foreach ($messages as $message) { ?>
    <div class="alert alert-success" role="alert"><?= e($message); ?></div>
  <?php } ?>

  <?php foreach ($errors as $error) { ?>
    <div class="alert alert-danger" role="alert"><?= e($error); ?></div>
  <?php } ?>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="first_name" class="form-label">Prénom</label>
        <input
          type="text"
          name="first_name"
          id="first_name"
          class="form-control"
          value="<?= e($form['first_name']); ?>"
          autocomplete="given-name"
          required
        >
      </div>
      <div class="col-md-6 mb-3">
        <label for="last_name" class="form-label">Nom</label>
        <input
          type="text"
          name="last_name"
          id="last_name"
          class="form-control"
          value="<?= e($form['last_name']); ?>"
          autocomplete="family-name"
          required
        >
      </div>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input
        type="email"
        name="email"
        id="email"
        class="form-control"
        value="<?= e($form['email']); ?>"
        autocomplete="email"
        required
      >
    </div>

    <div class="mb-4">
      <label for="password" class="form-label">Mot de passe</label>
      <input
        type="password"
        name="password"
        id="password"
        class="form-control"
        minlength="8"
        autocomplete="new-password"
        required
      >
      <div class="form-text">8 caractères minimum.</div>
    </div>

    <button type="submit" class="btn btn-primary w-100">Créer mon compte</button>
  </form>
</section>

<?php require_once 'templates/footer.php'; ?>
