<?php
require_once('../includes/db.php');

$stmt = $pdo->query("SELECT id, name, category, description, price, stock, image_url, image_path, created_at FROM products ORDER BY created_at ASC LIMIT 6");
$latest = $stmt->fetchAll();

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>
<section class="hero text-center d-flex flex-column justify-content-center align-items-center edit-content">
  <div class="container">
    <span class="hero-badge d-inline-flex align-items-center px-3 py-2 rounded-pill">
      <i class="fa-solid fa-seedling"></i>
      <span>Indoor &amp; Outdoor Plants • Soil • Pots &amp; Care</span>
    </span>
    <h1 class="display-4 fw-bold mt-3">GreenCart Plant Store</h1>
    <p class="lead mb-4">Fresh, healthy plants , The right tools to keep them thriving ,delivered to your door.</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="products.php" class="btn btn-success btn-lg px-4"><i class="fa-solid fa-bag-shopping me-2"></i>Shop
        Plants</a>
      <a href="contact.php" class="btn btn-outline-light btn-lg px-4"><i class="fa-regular fa-message me-2"></i>Ask for
        products</a>
    </div>
    <div class="row mt-5 g-3 justify-content-center">
      <div class="col-12 col-md-4 col-lg-3 d-flex">
        <div class="soft-card bg-dark bg-opacity-50 text-white p-3 w-100 h-100">
          <div class="fw-bold"><i class="fa-solid fa-truck-fast me-2"></i>Fast Delivery</div>
          <div class="small text-white-50">Same week shipping in most cities.</div>
        </div>
      </div>
      <div class="col-12 col-md-4 col-lg-3 d-flex">
        <div class="soft-card bg-dark bg-opacity-50 text-white p-3 w-100 h-100">
          <div class="fw-bold"><i class="fa-solid fa-shield-heart me-2"></i>Healthy Guarantee</div>
          <div class="small text-white-50">Care tips + replacement support.</div>
        </div>
      </div>
      <div class="col-12 col-md-4 col-lg-3 d-flex">
        <div class="soft-card bg-dark bg-opacity-50 text-white p-3 w-100 h-100">
          <div class="fw-bold"><i class="fa-solid fa-leaf me-2"></i>Eco Packaging</div>
          <div class="small text-white-50">Recyclable, secure, and clean.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-grid">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h2 class="section-title">A store built for plant lovers</h2>
        <p class="text-muted mb-4">GreenCart helps you choose the right plant for your home or office , with simple care
          guides, honest pricing, and real stock tracking.</p>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="soft-card p-3">
              <div class="fw-bold"><i class="fa-solid fa-sun me-2 text-success"></i>Light Matching</div>
              <div class="small text-muted">We label plants by low, medium, and bright light.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="soft-card p-3">
              <div class="fw-bold"><i class="fa-solid fa-droplet me-2 text-success"></i>Watering Plan</div>
              <div class="small text-muted">Weekly reminders based on plant type.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="soft-card p-3">
              <div class="fw-bold"><i class="fa-solid fa-plant-wilt me-2 text-success"></i>Pest Prevention</div>
              <div class="small text-muted">Simple steps to avoid common pests.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="soft-card p-3">
              <div class="fw-bold"><i class="fa-solid fa-hand-holding-heart me-2 text-success"></i>Care Support</div>
              <div class="small text-muted">Send us a message, we respond fast.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="soft-card overflow-hidden">
          <img class="w-100" style="height:380px;object-fit:cover" alt="plants" src="../public/images/about.webp">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2">
      <div>
        <h2 class="section-title mb-1">Latest products</h2>
        <p class="text-muted mb-0">Added recently by the store admin |dynamic from the database|.</p>
      </div>
      <a href="products.php" class="btn btn-outline-success">View all <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>

    <div class="row g-4 mt-2">
      <?php if (empty($latest)): ?>
        <div class="col-12">
          <div class="form-card bg-white p-4 border border-info-subtle">
            <div class="d-flex flex-wrap gap-3 align-items-start justify-content-between">
              <div class="d-flex gap-3 align-items-start">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center"
                  style="width:44px;height:44px">
                  <i class="fa-solid fa-seedling"></i>
                </div>
                <div>
                  <div class="fw-bold mb-1">No products yet</div>
                  <div class="text-muted">Create an account, Then log in to add your first plant product.</div>
                </div>
              </div>
              <div class="d-flex gap-2 flex-wrap">
                <a href="signup.php" class="btn btn-success btn-sm"><i class="fa-solid fa-user-plus me-2"></i>Create an
                  account</a>
                <a href="login.php" class="btn btn-outline-success btn-sm"><i
                    class="fa-solid fa-right-to-bracket me-2"></i>Log in</a>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php foreach ($latest as $p): ?>
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="card soft-card h-100 overflow-hidden">
            <img class="product-thumb" src="<?= h(product_image_src($p)) ?>" alt="<?= h($p['name']) ?>">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h5 class="card-title mb-1"><?= h($p['name']) ?></h5>
                  <div class="small text-muted"><i class="fa-solid fa-tag me-1"></i><?= h($p['category']) ?></div>
                </div>
                <div class="fw-bold text-success">SAR <?= number_format((float) $p['price'], 2) ?></div>
              </div>
              <p class="card-text text-muted mt-2" style="min-height:48px">
                <?= h(mb_strimwidth((string) $p['description'], 0, 90, '...')) ?>
              </p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="badge <?= ((int) $p['stock'] > 0) ? 'text-bg-success' : 'text-bg-secondary' ?>">
                  <?= ((int) $p['stock'] > 0) ? 'In stock: ' . (int) $p['stock'] : 'Out of stock' ?>
                </span>
                <a href="product_view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-success">Details</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>