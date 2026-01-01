<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isHome = ($currentPage === 'home.php');
?>
<?php if ($isHome): ?>
<section class="bg-dark text-white pt-5">
  <div class="container">
    <div class="row g-4 align-items-center pb-4">
      <div class="col-lg-8">
        <h2 class="section-title mb-1 Need help-edit">Need help choosing the right plant?</h2>
        <p class="mb-0 text-white-50">
          Tell us your room light and your schedule , we’ll recommend a plant that works for you.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="contact.php" class="btn btn-success btn-lg">
          <i class="fa-regular fa-message me-2"></i>Contact GreenCart
        </a>
      </div>
    </div>
    <hr class="border-secondary my-0">
    <div class="py-5">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="fw-bold h5"><i class="fa-solid fa-leaf me-2 text-success"></i>GreenCart</div>
          <p class="text-white-50 mb-0">Natural beauty for your space , plants, pots, and care products with fast delivery and friendly support.</p>
        </div>
        <div class="col-lg-4">
          <div class="fw-bold mb-2">Quick Links</div>
          <div class="footer-links d-flex flex-column gap-1">
            <a href="home.php">Home</a>
            <a href="products.php">Products</a>
            <a href="gallery.php">Gallery</a>
            <a href="contact.php">Contact</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="fw-bold mb-2">Contact</div>
          <div class="text-white-50 small">Al Bahah Downtown, King Abdulaziz Road, Al Bahah, Saudi Arabia</div>
          <div class="text-white-50 small">support@greencart.sa • +966 55 000 0000</div>
          <div class="mt-3 d-flex gap-2">
            <a class="btn btn-outline-light btn-sm" href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a class="btn btn-outline-light btn-sm" href="#" aria-label="X"><i class="fa-brands fa-twitter"></i></a>
            <a class="btn btn-outline-light btn-sm" href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
          </div>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <div class="d-flex justify-content-between flex-wrap gap-2 small text-white-50">
        <div>© <?=date('Y')?> GreenCart. All rights reserved.</div>
        <div>Made for Web Technologies 2.</div>
      </div>
    </div>
  </div>
</section>

<?php else: ?>
<footer class="bg-dark text-white mt-5">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="fw-bold h5"><i class="fa-solid fa-leaf me-2 text-success"></i>GreenCart</div>
        <p class="text-white-50 mb-0">Natural beauty for your space plants, pots, and care products with fast delivery and friendly support.</p>
      </div>
      <div class="col-lg-4">
        <div class="fw-bold mb-2">Quick Links</div>
        <div class="footer-links d-flex flex-column gap-1">
          <a href="home.php">Home</a>
          <a href="products.php">Products</a>
          <a href="gallery.php">Gallery</a>
          <a href="contact.php">Contact</a>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="fw-bold mb-2">Contact</div>
        <div class="text-white-50 small">Al Bahah Downtown, King Abdulaziz Road, Al Bahah, Saudi Arabia</div>
        <div class="text-white-50 small">support@greencart.sa • +966 55 000 0000</div>
        <div class="mt-3 d-flex gap-2">
          <a class="btn btn-outline-light btn-sm" href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a class="btn btn-outline-light btn-sm" href="#" aria-label="X"><i class="fa-brands fa-twitter"></i></a>
          <a class="btn btn-outline-light btn-sm" href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
        </div>
      </div>
    </div>
    <hr class="border-secondary my-4">
    <div class="d-flex justify-content-between flex-wrap gap-2 small text-white-50">
      <div>© <?=date('Y')?> GreenCart. All rights reserved.</div>
      <div>Made for Web Technologies 2.</div>
    </div>
  </div>
</footer>

<?php endif; ?>

<script src="../public/js/bootstrap.bundle.min.js"></script>
<script>
  (function () {
    try {
      if (!window.bootstrap) return;
      document.querySelectorAll('.toast').forEach(function (el) {
        bootstrap.Toast.getOrCreateInstance(el).show();
      });
    } catch (e) {}
  })();
</script>
</body>
</html>
