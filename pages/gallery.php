<?php
require_once('../includes/db.php');

$stmt = $pdo->query("
  SELECT id, name, category, image_url, image_path 
  FROM products 
  ORDER BY created_at ASC
  LIMIT 12
");
$items = $stmt->fetchAll();

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
      <div>
        <h1 class="section-title mb-1">Gallery</h1>
        <div class="text-muted mt-2">
          A collection of images highlighting our products and plant styling ideas.
        </div>
      </div>
      <a class="btn btn-outline-success" href="products.php">
        <i class="fa-solid fa-bag-shopping me-2"></i>Browse Products
      </a>
    </div>

    <div class="row g-4 mt-3">
      <?php
        $corners = [
          [
            'title' => 'Indoor Corner',
            'desc'  => 'Plant styling ideas for homes and offices.',
            'src'   => 'https://www.elfinview.com/wp-content/uploads/2024/06/Calathea-Tropical-Indoor-Plants-919x1024.webp'
          ],
          [
            'title' => 'Outdoor Corner',
            'desc'  => 'Outdoor plants, balconies, and garden inspiration.',
            'src'   => 'https://www.ikea.com/sa/en/images/products/foerenlig-plant-pot-in-outdoor-white__0917258_pe785704_s5.jpg?f=s'
          ],
          [
            'title' => 'Succulents Corner',
            'desc'  => 'Low-maintenance succulents and cactus collections.',
            'src'   => 'https://m.media-amazon.com/images/I/71YcP2ntCZL.jpg'
          ],
          [
            'title' => 'Pots & Soil Corner',
            'desc'  => 'Pots, soil mixes, and planting essentials.',
            'src'   => 'https://cdn.patchplants.com/uploads/16_9_Hero_min_643058156d.jpg'
          ],
        ];

        foreach ($corners as $corner):
      ?>
        <div class="col-12 col-md-6 col-lg-3">
          <div class="card soft-card overflow-hidden h-100">
            <img
              src="<?= h($corner['src']) ?>"
              class="product-thumb"
              alt="<?= h($corner['title']) ?>"
            >
            <div class="card-body">
              <div class="fw-bold"><?= h($corner['title']) ?></div>
              <div class="small text-muted"><?= h($corner['desc']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <hr class="my-5">
    <h2 class="h4 mb-3 Product-edit">Latest Product Photos</h2>

    <?php if (empty($items)): ?>
      <div class="alert alert-white soft-card">
        <div class="text-center py-5">
          <div class="mb-3">
            <i class="fa-solid fa-box-open fa-3x text-success"></i>
          </div>
          <p class="mb-0">No products available yet. Add products to display them here.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($items as $p): ?>
          <div class="col-12 col-sm-6 col-lg-3">
            <a class="text-decoration-none" href="product_view.php?id=<?= $p['id'] ?>">
              <div class="card soft-card overflow-hidden h-100">
                <img
                  src="<?= h(product_image_src($p)) ?>"
                  class="product-thumb"
                  alt="<?= h($p['name']) ?>"
                >
                <div class="card-body">
                  <div class="fw-bold text-dark mb-1"><?= h($p['name']) ?></div>
                  <div class="small text-muted">
                    <i class="fa-solid fa-tag me-1"></i><?= h($p['category']) ?>
                  </div>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php include('../includes/footer.php'); ?>
