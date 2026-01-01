<?php
require_once('../includes/db.php');
$cats = $pdo->query("SELECT DISTINCT TRIM(category) AS category FROM products WHERE TRIM(category) <> '' ORDER BY TRIM(category) COLLATE NOCASE ASC")->fetchAll();
$defaultCategories = ['Indoor', 'Outdoor', 'Low Light', 'Succulents', 'Pots & Soil'];

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');
?>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <h1 class="section-title">Products</h1>
        <p class="text-muted mb-0">This page provides a choice for the user (category dropdown + quick category grid).
          After choosing, you will be redirected to a dynamic page that loads products from the database.</p>
      </div>
      <div class="col-lg-5">
        <div class="form-card bg-grid p-4">
          <div class="fw-bold mb-2"><i class="fa-solid fa-filter me-2 text-success"></i>Find products</div>
          <form class="row g-2" method="get" action="product_list.php">
            <div class="col-12">
              <input class="form-control" type="text" name="q" placeholder="Search by name or description...">
            </div>
            <div class="col-12 col-md-7">
              <select class="form-select" name="category">
                <option value="">All categories</option>
                <?php
                $seen = [];
                $canon = [];

                foreach ($defaultCategories as $dc) {
                  $k = strtolower(trim($dc));
                  $seen[$k] = true;
                  $canon[$k] = $dc;
                }

                foreach ($cats as $c) {
                  $v = trim((string) $c['category']);
                  if ($v === '')
                    continue;
                  $k = strtolower($v);
                  $seen[$k] = true;
                  if (!isset($canon[$k]))
                    $canon[$k] = $v;
                }

                $options = array_values($canon);
                sort($options, SORT_NATURAL | SORT_FLAG_CASE);
                ?>
                <?php foreach ($options as $opt): ?>
                  <option value="<?= h($opt) ?>"><?= h($opt) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-5 d-grid">
              <button class="btn btn-success" type="submit"><i
                  class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <hr class="my-4">

    <h2 class="h4 mb-3 Browse-1">Browse by category</h2>
    <div class="row g-3">
      <?php
      $defaultCats = [
        ['Indoor', 'Low-light favorites for bedrooms & offices', 'fa-house-chimney'],
        ['Outdoor', 'Balcony & patio plants with stronger light', 'fa-sun'],
        ['Succulents', 'Drought-friendly plants for busy days', 'fa-solid fa-plant-wilt'],
        ['Pots & Soil', 'Everything your plant needs to grow', 'fa-box'],
      ];
      ?>
      <?php foreach ($defaultCats as $item): ?>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="text-decoration-none" href="product_list.php?category=<?= urlencode($item[0]) ?>">
            <div class="soft-card p-3 h-100">
              <div class="d-flex align-items-center gap-2">
                <div
                  class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                  style="width:40px;height:40px">
                  <i class="fa-solid <?= $item[2] ?>"></i>
                </div>
                <div>
                  <div class="fw-bold text-dark"><?= $item[0] ?></div>
                  <div class="small text-muted"><?= $item[1] ?></div>
                </div>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4">
      <a class="btn btn-outline-success" href="product_list.php"><i class="fa-solid fa-table-list me-2"></i>View
        products list (dynamic)</a>
      <?php if (is_logged_in()): ?>
        <a class="btn btn-success ms-2" href="add_product.php"><i class="fa-solid fa-plus me-2"></i>Add new product</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>