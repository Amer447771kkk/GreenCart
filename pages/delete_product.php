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
$stmt = $pdo->prepare("SELECT image_path FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

$del = $pdo->prepare("DELETE FROM products WHERE id = :id");
$del->execute([':id' => $id]);
if (!empty($p['image_path']) && str_contains($p['image_path'], '../public/uploads/')) {
  $path = __DIR__.'/../public/uploads/'.basename($p['image_path']);
  if (is_file($path)) { @unlink($path); }
}

set_flash('success', 'Product deleted.');
redirect('product_list.php');
?>
