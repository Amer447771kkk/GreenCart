<?php
require_once('../includes/db.php');

$category = trim($_GET['category'] ?? '');
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];

if ($category !== '') {
  $where[] = 'TRIM(LOWER(category)) = TRIM(LOWER(:cat))';
  $params[':cat'] = $category;
}
if ($q !== '') {
  $where[] = '(name LIKE :q OR description LIKE :q)';
  $params[':q'] = '%' . $q . '%';
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$countStmt = $pdo->prepare("SELECT COUNT(*) AS c FROM products {$whereSql}");
$countStmt->execute($params);
$total = (int) ($countStmt->fetch()['c'] ?? 0);

$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages)
  $page = $totalPages;
$offset = ($page - 1) * $perPage;

$sql = "SELECT id, name, category, description, price, stock, image_url, image_path, created_at
        FROM products {$whereSql}
        ORDER BY created_at ASC
        LIMIT {$perPage} OFFSET {$offset}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include('../includes/header.php');
include('../includes/navbar.php');
include('../includes/alerts.php');

function page_link($p)
{
  $q = $_GET;
  $q['page'] = $p;
  return 'product_list.php?' . http_build_query($q);
}
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
      <div>
        <h1 class="section-title mb-1">Product Results</h1>
        <div class="text-muted">Explore our selection of fresh, eco-friendly Plants products.</div>
      </div>
      <div class="d-flex gap-2 flex-wrap align-items-center">
        <a class="btn btn-outline-success" href="products.php"><i class="fa-solid fa-arrow-left me-2"></i>Back to
          choices</a>
        <?php if (is_logged_in()): ?>
          <a class="btn btn-success" href="add_product.php"><i class="fa-solid fa-plus me-2"></i>Add Product</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="form-card bg-white p-4 mt-4">
      <form class="row g-2" method="get" action="product_list.php">
        <div class="col-12 col-lg-4">
          <input class="form-control" type="text" name="q" value="<?= h($q) ?>"
            placeholder="Search by name or description...">
        </div>
        <div class="col-12 col-lg-4">
          <input class="form-control" type="text" name="category" value="<?= h($category) ?>"
            placeholder="Category (e.g., Indoor)">
        </div>
        <div class="col-12 col-lg-2 d-grid">
          <button class="btn btn-success" type="submit"><i class="fa-solid fa-magnifying-glass me-2"></i>Apply</button>
        </div>
        <div class="col-12 col-lg-2 d-grid">
          <a class="btn btn-outline-secondary" href="product_list.php">Reset</a>
        </div>
      </form>
      <div class="small text-muted mt-2">Showing <b><?= count($products) ?></b> items on page <b><?= $page ?></b> /
        <b><?= $totalPages ?></b> (total: <?= $total ?>).
      </div>
    </div>

    <?php if (empty($products)): ?>
      <div class="mt-4">
        <div class="form-card bg-white p-4 border border-warning-subtle">
          <div class="d-flex flex-wrap gap-3 align-items-start justify-content-between">
            <div class="d-flex gap-3 align-items-start">
              <div
                class="rounded-circle bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center"
                style="width:44px;height:44px">
                <i class="fa-solid fa-magnifying-glass"></i>
              </div>
              <div>
                <div class="fw-bold mb-1">No products matched your filters</div>
                <div class="text-muted">Try a different search term or clear filters to see all products.</div>
              </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <a class="btn btn-outline-secondary btn-sm" href="product_list.php"><i
                  class="fa-solid fa-rotate-left me-2"></i>Reset</a>
              <a class="btn btn-outline-success btn-sm" href="products.php"><i
                  class="fa-solid fa-arrow-left me-2"></i>Back</a>
            </div>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="row g-4 mt-2">
        <?php foreach ($products as $p): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <div class="card soft-card h-100 overflow-hidden">
              <img class="product-thumb" src="<?= h(product_image_src($p)) ?>" alt="<?= h($p['name']) ?>">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h5 class="card-title mb-1"><?= h($p['name']) ?></h5>
                    <div class="fw-bold text-success">SAR <?= number_format((float) $p['price'], 2) ?></div>
                  </div>
                  <div class="text-end"><a class="btn btn-sm btn-outline-success"
                      href="product_view.php?id=<?= $p['id'] ?>">Details</a></div>
                </div>
                <p class="text-muted mt-2 mb-3"><?= h(mb_strimwidth((string) $p['description'], 0, 110, '...')) ?></p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge <?= ((int) $p['stock'] > 0) ? 'text-bg-success' : 'text-bg-secondary' ?>">
                    <?= ((int) $p['stock'] > 0) ? 'In stock: ' . (int) $p['stock'] : 'Out of stock' ?>
                  </span>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="form-card bg-white p-4 mt-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div class="fw-bold"><i class="fa-solid fa-table me-2 text-success"></i> Table View</div>
          <div class="small text-muted">products-Available</div>
        </div>
        <div class="table-responsive mt-3">
          <table class="table table-hover table-sm align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Created</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td><?= $p['id'] ?></td>
                  <td class="fw-semibold"><?= h($p['name']) ?></td>
                  <td><?= h($p['category']) ?></td>
                  <td>SAR <?= number_format((float) $p['price'], 2) ?></td>
                  <td><?= $p['stock'] ?></td>
                  <td class="small text-muted"><?= h($p['created_at']) ?></td>
                  <td class="text-end"><a class="btn btn-sm btn-outline-success"
                      href="product_view.php?id=<?= $p['id'] ?>">View</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <nav class="mt-3" aria-label="Product pagination">
          <ul class="pagination mb-0 flex-wrap">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= h(page_link(max(1, $page - 1))) ?>">Previous</a>
            </li>
            <?php
            $start = max(1, $page - 2);
            $end = min($totalPages, $page + 2);
            for ($i = $start; $i <= $end; $i++):
              ?>
              <li class="page-item <?= ($i === $page) ? 'active' : '' ?>"><a class="page-link"
                  href="<?= h(page_link($i)) ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= h(page_link(min($totalPages, $page + 1))) ?>">Next</a>
            </li>
          </ul>
        </nav>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include('../includes/footer.php'); ?>