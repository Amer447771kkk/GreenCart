<?php
require_once('../includes/db.php');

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

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
      <div>
        <h1 class="section-title mb-1">Product Details</h1>
        <div class="text-muted">Single record view (loaded dynamically from the database).</div>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-success" href="product_list.php"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
        <?php if(is_logged_in()): ?>
          <a class="btn btn-success" href="edit_product.php?id=<?=$p['id']?>"><i class="fa-solid fa-pen-to-square me-2"></i>Edit</a>
          <a class="btn btn-outline-danger" href="delete_product.php?id=<?=$p['id']?>" onclick="return confirm('Delete this product?');"><i class="fa-solid fa-trash me-2"></i>Delete</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="row g-4 mt-2">
      <div class="col-lg-6">
        <div class="soft-card overflow-hidden">
          <img class="w-100" style="height:420px;object-fit:cover" src="<?=h(product_image_src($p))?>" alt="<?=h($p['name'])?>">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-card bg-white p-4">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h2 class="h3 fw-bold mb-1"><?=h($p['name'])?></h2>
              <div class="text-muted"><i class="fa-solid fa-tag me-2"></i><?=h($p['category'])?></div>
            </div>
            <div class="h4 fw-bold text-success mb-0">SAR <?=number_format((float)$p['price'],2)?></div>
          </div>
          <hr>
            <div class="row g-3">
            <div class="col-12">
              <div class="small text-muted mb-1">Description</div>
              <div class="text-break"><?=nl2br(h($p['description']))?></div>
            </div>
            <div class="col-md-6">
              <div class="small text-muted mb-1">Stock</div>
              <span class="badge <?=((int)$p['stock']>0)?'text-bg-success':'text-bg-secondary'?>">
                <?=((int)$p['stock']>0)?'Available: '.(int)$p['stock']:'Out of stock'?>
              </span>
            </div>
            <div class="col-md-6">
              <div class="small text-muted mb-1">Created at</div>
              <div class="small"><?=h($p['created_at'])?></div>
            </div>
          </div>

          <div class="mt-4 d-flex gap-2 flex-wrap">
            <a class="btn btn-success" href="contact.php?subject=<?=urlencode('Question about: '.$p['name'])?>"><i class="fa-regular fa-message me-2"></i>Ask about this product</a>
            <a class="btn btn-outline-success" href="product_list.php?category=<?=urlencode($p['category'])?>">More in <?=h($p['category'])?></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
