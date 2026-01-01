<?php
require_once('../includes/db.php');

if (!is_logged_in()) {
  set_flash('warning', 'Please log in first to add products.');
  redirect('login.php');
}

$errors = [];
$uploadDir = __DIR__.'/../public/uploads';
if (!is_dir($uploadDir)) {
  @mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $category = trim($_POST['category'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  $stock = (int)($_POST['stock'] ?? 0);
  $image_url = trim($_POST['image_url'] ?? '');
  $image_path = null;

  if ($name === '') $errors[] = 'Product name is required.';
  if ($category === '') $errors[] = 'Category is required.';
  if ($price <= 0) $errors[] = 'Price must be greater than 0.';
  if ($stock < 0) $errors[] = 'Stock cannot be negative.';

  if (!empty($_FILES['image_file']['name'])) {
    $tmp = $_FILES['image_file']['tmp_name'] ?? '';
    $err = $_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_OK && is_uploaded_file($tmp)) {
      $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
      $allowed = ['jpg','jpeg','png','webp'];
      if (!in_array($ext, $allowed, true)) {
        $errors[] = 'Image upload: only JPG, PNG, or WEBP allowed.';
      } else {
        $fileName = 'p_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
        $dest = $uploadDir.'/'.$fileName;
        if (move_uploaded_file($tmp, $dest)) {
          $image_path = '../public/uploads/'.$fileName;
          $image_url = '';
        } else {
          $errors[] = 'Failed to upload image. Please try again.';
        }
      }
    } elseif ($err !== UPLOAD_ERR_NO_FILE) {
      $errors[] = 'Image upload error.';
    }
  }

  if ($image_url !== '' && !filter_var($image_url, FILTER_VALIDATE_URL)) {
    $errors[] = 'Image URL is not valid.';
  }

  if (empty($errors)) {
    $stmt = $pdo->prepare("INSERT INTO products (name, category, description, price, stock, image_url, image_path) VALUES (:n, :c, :d, :p, :s, :iu, :ip)");
    $stmt->execute([
      ':n' => $name,
      ':c' => $category,
      ':d' => $description,
      ':p' => $price,
      ':s' => $stock,
      ':iu' => $image_url !== '' ? $image_url : null,
      ':ip' => $image_path,
    ]);
    set_flash('success', 'Product added successfully!');
    redirect('product_list.php');
  }
}

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
      <div>
        <h1 class="section-title mb-1">Add a New Product</h1>
        <div class="text-muted">Data entry form that saves a new record in the <b>products</b> table.</div>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-success" href="product_list.php"><i class="fa-solid fa-arrow-left me-2"></i>Back to list</a>
      </div>
    </div>

    <div class="row justify-content-center mt-4">
      <div class="col-lg-8">
        <div class="form-card bg-white p-4">
          <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
              <div class="fw-bold mb-1">Please fix the following:</div>
              <ul class="mb-0">
                <?php foreach($errors as $e): ?><li><?=h($e)?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-md-7">
                <label class="form-label">Product Name</label>
                <input class="form-control" name="name" value="<?=h($_POST['name'] ?? '')?>" placeholder="e.g., Monstera Deliciosa" required>
              </div>
              <div class="col-md-5">
                <label class="form-label">Category</label>
                <input class="form-control" name="category" value="<?=h($_POST['category'] ?? '')?>" placeholder="Indoor / Outdoor / Succulents / Pots & Soil" required>
              </div>

              <div class="col-md-4">
                <label class="form-label">Price (SAR)</label>
                <input class="form-control" type="number" step="0.01" min="0" name="price" value="<?=h($_POST['price'] ?? '')?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Stock</label>
                <input class="form-control" type="number" min="0" name="stock" value="<?=h($_POST['stock'] ?? '0')?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Image URL (optional)</label>
                <input class="form-control" name="image_url" value="<?=h($_POST['image_url'] ?? '')?>" placeholder="https://...">
              </div>

              <div class="col-12">
                <label class="form-label">Upload Image (optional)</label>
                <input class="form-control" type="file" name="image_file" accept="image/*">
                <div class="form-text">You can use either a URL or upload a file. If you upload a file, it will be used first.</div>
              </div>

              <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4" placeholder="Write short care tips, light needs, and what makes it special..."><?=h($_POST['description'] ?? '')?></textarea>
              </div>

              <div class="col-12 d-grid">
                <button class="btn btn-success btn-lg" type="submit"><i class="fa-solid fa-plus me-2"></i>Add Product</button>
              </div>
            </div>
          </form>
        </div>

        <div class="small text-muted mt-3">Logged in as <b><?=h(current_user()['name'] ?? 'User')?></b>.</div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
