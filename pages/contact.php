<?php
require_once('../includes/db.php');

$errors = [];
$sent = false;
$prefSubject = trim($_GET['subject'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $full_name = trim($_POST['full_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($full_name === '') $errors[] = 'Full name is required.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
  if ($subject === '') $errors[] = 'Subject is required.';
  if ($message === '' || strlen($message) < 10) $errors[] = 'Message should be at least 10 characters.';

  if (empty($errors)) {
    $stmt = $pdo->prepare("INSERT INTO contact_messages (full_name, email, subject, message) VALUES (:n, :e, :s, :m)");
    $stmt->execute([':n'=>$full_name, ':e'=>$email, ':s'=>$subject, ':m'=>$message]);
    set_flash('success', 'Thanks! Your message was sent successfully.');
    redirect('contact.php');
  }
}

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="soft-card bg-white p-4 h-100">
          <h1 class="section-title mb-2 Contact-2">Contact GreenCart</h1>
          <p class="text-muted">Ask about plant care, delivery, or bulk orders for offices and events.</p>

          <div class="mt-4">
            <div class="d-flex gap-3 mb-3">
              <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div>
                <div class="fw-bold">Address</div>
                <div class="text-muted small">Al Bahah Downtown, King Abdulaziz Road, Al Bahah, Saudi Arabia</div>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3">
              <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px">
                <i class="fa-solid fa-phone"></i>
              </div>
              <div>
                <div class="fw-bold">Phone</div>
                <div class="text-muted small">+966 55 000 0000</div>
              </div>
            </div>

            <div class="d-flex gap-3">
              <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px">
                <i class="fa-solid fa-envelope"></i>
              </div>
              <div>
                <div class="fw-bold">Email</div>
                <div class="text-muted small">support@greencart.sa</div>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <div class="fw-bold mb-2 Business-2">Business hours</div>
          <ul class="small text-muted mb-0">
            <li>Sat–Thu: 10:00 AM – 10:00 PM</li>
            <li>Friday: 2:00 PM – 10:00 PM</li>
          </ul>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="form-card bg-white p-4 h-100">
          <div class="fw-bold mb-2"><i class="fa-regular fa-message me-2 text-success"></i>Send us a message</div>

          <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach($errors as $e): ?><li><?=h($e)?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full name</label>
                <input class="form-control" name="full_name" value="<?=h($_POST['full_name'] ?? (current_user()['name'] ?? ''))?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" value="<?=h($_POST['email'] ?? (current_user()['email'] ?? ''))?>" required>
              </div>
              <div class="col-12">
                <label class="form-label">Subject</label>
                <input class="form-control" name="subject" value="<?=h($_POST['subject'] ?? $prefSubject)?>" placeholder="e.g., Which plant works in low light?" required>
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea class="form-control" name="message" rows="5" placeholder="Write your question with details about sunlight, watering, and room temperature..." required><?=h($_POST['message'] ?? '')?></textarea>
              </div>
              <div class="col-12 d-grid">
                <button class="btn btn-success btn-lg" type="submit">Send message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
