<?php
require_once(__DIR__.'/db.php');
$flash = pop_flash();
if (!$flash) return;

$type = in_array($flash['type'], ['success','danger','warning','info'], true) ? $flash['type'] : 'info';
$msg  = (string)($flash['message'] ?? '');

$icons = [
  'success' => 'fa-circle-check',
  'danger'  => 'fa-circle-xmark',
  'warning' => 'fa-triangle-exclamation',
  'info'    => 'fa-circle-info',
];
$icon = $icons[$type] ?? 'fa-circle-info';
?>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080">
  <div id="gcToast" class="toast align-items-center text-bg-<?=$type?> border-0 show" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3500" data-bs-autohide="true">
    <div class="d-flex">
      <div class="toast-body">
        <i class="fa-solid <?=$icon?> me-2"></i><?=h($msg)?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
