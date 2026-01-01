<?php
require_once('../includes/db.php');

if (is_logged_in()) {
  set_flash('info', 'You are already logged in.');
  redirect('home.php');
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = (string) ($_POST['password'] ?? '');

  if ($name === '' || strlen($name) < 2)
    $errors[] = 'Please enter your name.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = 'Please enter a valid email.';
  if (strlen($password) < 6)
    $errors[] = 'Password must be at least 6 characters.';

  if (empty($errors)) {
    $check = $pdo->prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
    $check->execute([':e' => $email]);
    if ($check->fetch()) {
      $errors[] = 'This email is already registered. Please log in.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $ins = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:n, :e, :p)");
      $ins->execute([':n' => $name, ':e' => $email, ':p' => $hash]);
      set_flash('success', 'Account created successfully. Please log in.');
      redirect('login.php');
    }
  }
}

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="form-card bg-white p-4">
          <div class="d-flex align-items-center gap-2 mb-2">
            <div
              class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
              style="width:44px;height:44px">
              <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
              <h1 class="h3 fw-bold mb-0 text-success">Sign Up</h1>
              <div class="text-muted small">Create your admin account to manage products.</div>
            </div>
          </div>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                  <li><?= h($e) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="pOST">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full name</label>
                <input class="form-control" name="name" value="<?= h($_POST['name'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" required>
              </div>
              <div class="col-12">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
                <div class="form-text">Minimum 6 characters.</div>
              </div>
              <div class="col-12 d-grid">
                <button class="btn btn-success btn-lg" type="submit">Create account</button>
              </div>
            </div>
          </form>

          <div class="text-muted small mt-3">Already have an account? <a class="Create-edit" href="login.php">Login</a>.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>