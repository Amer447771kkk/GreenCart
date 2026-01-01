<?php
require_once('../includes/db.php');

if (!is_logged_in()) {
  set_flash('warning', 'Please log in first.');
  redirect('login.php');
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  set_flash('warning', 'Invalid product ID.');
  redirect('product_list.php');
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();
if (!$p) {
  set_flash('warning', 'Product not found.');
  redirect('product_list.php');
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
  $image_path = $p['image_path'] ?? null;

  if ($name === '') $errors[] = 'Product name is required.';
  if ($category === '') $errors[] = 'Category is required.';
  if ($price <= 0) $errors[] = 'Price must be greater than 0.';
  if ($stock < 0) $errors[] = 'Stock cannot be negative.';

  if ($image_url !== '' && !filter_var($image_url, FILTER_VALIDATE_URL)) {
    $errors[] = 'Image URL is not valid.';
  }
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
    }
  }

  if (empty($errors)) {
    $upd = $pdo->prepare("UPDATE products SET name=:n, category=:c, description=:d, price=:p, stock=:s, image_url=:iu, image_path=:ip WHERE id=:id");
    $upd->execute([
      ':n' => $name,
      ':c' => $category,
      ':d' => $description,
      ':p' => $price,
      ':s' => $stock,
      ':iu' => $image_url !== '' ? $image_url : null,
      ':ip' => $image_path,
      ':id' => $id,
    ]);
    set_flash('success', 'Product updated successfully!');
    redirect('product_view.php?id='.$id);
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
        <h1 class="section-title mb-1">Edit Product</h1>
        <div class="text-muted">Update an existing record in the database.</div>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-success" href="product_view.php?id=<?=$p['id']?>"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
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
                <input class="form-control" name="name" value="<?=h($_POST['name'] ?? $p['name'])?>" required>
              </div>
              <div class="col-md-5">
                <label class="form-label">Category</label>
                <input class="form-control" name="category" value="<?=h($_POST['category'] ?? $p['category'])?>" required>
              </div>

              <div class="col-md-4">
                <label class="form-label">Price (SAR)</label>
                <input class="form-control" type="number" step="0.01" min="0" name="price" value="<?=h($_POST['price'] ?? $p['price'])?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Stock</label>
                <input class="form-control" type="number" min="0" name="stock" value="<?=h($_POST['stock'] ?? $p['stock'])?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Image URL (optional)</label>
                <input class="form-control" name="image_url" value="<?=h($_POST['image_url'] ?? ($p['image_url'] ?? ''))?>" placeholder="https://...">
              </div>

              <div class="col-12">
                <label class="form-label">Upload New Image (optional)</label>
                <input class="form-control" type="file" name="image_file" accept="image/*">
                <div class="form-text">If you upload a file, it will replace the URL.</div>
              </div>

              <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4"><?=h($_POST['description'] ?? ($p['description'] ?? ''))?></textarea>
              </div>

              <div class="col-12 d-grid">
                <button class="btn btn-success btn-lg" type="submit"><i class="fa-solid fa-check me-2"></i>Save Changes</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
