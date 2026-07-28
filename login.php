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
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'La session du formulaire a expiré. Merci de réessayer.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($_POST['password'])) {
        $errors[] = 'Veuillez renseigner un email valide et votre mot de passe.';
    } else {
        $user = verifyUserLoginPassword($pdo, $email, $_POST['password']);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            header('Location: index.php');
            exit;
        }

        $errors[] = 'Email ou mot de passe incorrect.';
    }
}

$pageTitle = 'Connexion';
require_once 'templates/header.php';
?>

<section class="auth-panel mx-auto my-5">
  <span class="eyebrow">Espace membre</span>
  <h1>Connexion</h1>
  <p class="text-muted">Connectez-vous pour publier une nouvelle recette.</p>

  <?php foreach ($errors as $error) { ?>
    <div class="alert alert-danger" role="alert"><?= e($error); ?></div>
  <?php } ?>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input
        type="email"
        name="email"
        id="email"
        class="form-control"
        value="<?= e($email); ?>"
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
        autocomplete="current-password"
        required
      >
    </div>

    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
  </form>

  <p class="text-center text-muted small mt-4 mb-0">
    Pas encore de compte ? <a href="inscription.php">S’inscrire</a>
  </p>
</section>

<?php require_once 'templates/footer.php'; ?>
