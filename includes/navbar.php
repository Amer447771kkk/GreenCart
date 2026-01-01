<?php require_once("../includes/db.php");
$current = basename($_SERVER['PHP_SELF']);
function active($page, $current){ return $page === $current ? 'active' : ''; }
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="home.php">
      <i class="fa-solid fa-leaf me-2"></i>GreenCart
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#gcNav" aria-controls="gcNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="gcNav">
      <ul class="navbar-nav ms-auto gap-lg-2">
        <li class="nav-item"><a class="nav-link <?=active('home.php',$current)?>" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?=active('products.php',$current)?>" href="products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link <?=active('gallery.php',$current)?>" href="gallery.php">Gallery</a></li>
        <li class="nav-item"><a class="nav-link <?=active('contact.php',$current)?>" href="contact.php">Contact</a></li>
<?php if(!is_logged_in()): ?>
        <li class="nav-item"><a class="nav-link <?=active('login.php',$current)?>" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link <?=active('signup.php',$current)?>" href="signup.php">Sign Up</a></li>
<?php else: ?>
        <li class="nav-item"><a class="nav-link <?=active('add_product.php',$current)?>" href="add_product.php"><i class="fa-solid fa-plus me-1"></i>Add Product</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</a></li>
<?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
