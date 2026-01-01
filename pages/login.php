<?php
require_once('../includes/db.php');

if (is_logged_in()) {
  set_flash('info', 'You are already logged in.');
  redirect('home.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
  if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

  if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = :e LIMIT 1");
    $stmt->execute([':e' => $email]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password'])) {
      $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email']];
      set_flash('success', 'Welcome back, '.$u['name'].'!');
      redirect('home.php');
    } else {
      $errors[] = 'Incorrect email or password.';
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
      <div class="col-lg-6">
        <div class="form-card bg-white p-4">
          <div class="d-flex align-items-center gap-2 mb-2">
            <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px">
              <i class="fa-solid fa-right-to-bracket"></i>
            </div>
            <div>
              <h1 class="h3 fw-bold mb-0 text-success">Login</h1>
              <div class="text-muted small">Access your admin tools to add products.</div>
            </div>
          </div>

          <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach($errors as $e): ?><li><?=h($e)?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" value="<?=h($_POST['email'] ?? '')?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="password" required>
            </div>
            <div class="d-grid">
              <button class="btn btn-success btn-lg" type="submit">Login</button>
            </div>
            <div class="text-muted small mt-3">Don’t have an account? <a class="Create-edit" href="signup.php">Create one</a>.</div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
