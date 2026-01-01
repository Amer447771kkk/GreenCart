<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$DB_DIR = realpath(__DIR__ . '/../sql');
if ($DB_DIR === false) {
  http_response_code(500);
  echo "<h2 style='font-family:Arial'>Database setup error</h2>";
  echo "<p style='font-family:Arial'>Cannot find the <b>sql</b> folder.</p>";
  exit;
}

$DB_FILE     = $DB_DIR . DIRECTORY_SEPARATOR . 'greencart.sqlite';
$SCHEMA_FILE = $DB_DIR . DIRECTORY_SEPARATOR . 'schema_sqlite.sql';
function ensure_sqlite_schema(PDO $pdo, string $schemaFile): void {
  $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='products' LIMIT 1");
  $exists = (bool)$stmt->fetchColumn();
  if ($exists) return;

  if (!is_file($schemaFile)) {
    throw new RuntimeException("Missing schema file: " . $schemaFile);
  }

  $sql = file_get_contents($schemaFile);
  if ($sql === false || trim($sql) === '') {
    throw new RuntimeException("Schema file is empty: " . $schemaFile);
  }

  $pdo->exec($sql);
}

try {
  if (!is_writable($DB_DIR)) {
    throw new RuntimeException("The folder is not writable: " . $DB_DIR);
  }

  $pdo = new PDO(
    "sqlite:" . $DB_FILE,
    null,
    null,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
  $pdo->exec("PRAGMA foreign_keys = ON;");
  $pdo->exec("PRAGMA busy_timeout = 5000;");

  ensure_sqlite_schema($pdo, $SCHEMA_FILE);

} catch (Throwable $e) {
  http_response_code(500);
  echo "<h2 style='font-family:Arial'>Database connection error</h2>";
  echo "<p style='font-family:Arial'>
          This project now uses <b>SQLite</b>. Make sure the file
          <b>sql/greencart.sqlite</b> can be created, and the schema file
          <b>sql/schema_sqlite.sql</b> exists.
        </p>";
  echo "<pre style='background:#111;color:#0f0;padding:12px;border-radius:8px;overflow:auto'>"
        . htmlspecialchars($e->getMessage()) .
       "</pre>";
  exit;
}

function is_logged_in(): bool {
  return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function current_user() {
  return $_SESSION['user'] ?? null;
}

function redirect(string $to) {
  header("Location: {$to}");
  exit;
}

function h($str): string {
  return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message){
  $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pop_flash(){
  if (empty($_SESSION['flash'])) return null;
  $f = $_SESSION['flash'];
  unset($_SESSION['flash']);
  return $f;
}
function product_image_src(array $p): string {
  if (!empty($p['image_path'])) return $p['image_path'];
  if (!empty($p['image_url'])) return $p['image_url'];
  if (!empty($p['image'])) return $p['image'];
  return '../public/images/product-placeholder.svg';
}
