# GreenCart (Web Technologies 2 Project)

Dynamic website for purchasing/browsing products (Plant Store) built with **PHP + SQLite (PDO) + Bootstrap 5**.

## Pages (6+)
- Home (root) – `index.php` → `pages/home.php`
- Products Choice Page – `pages/products.php`
- Product Results + Pagination (5 per page) – `pages/product_list.php`
- Single Product View – `pages/product_view.php`
- Add Product (DB Insert) – `pages/add_product.php`
- Edit Product – `pages/edit_product.php`
- Delete Product – `pages/delete_product.php`
- Gallery – `pages/gallery.php`
- Contact – `pages/contact.php` (saves messages in DB)
- Login/Signup/Logout – `pages/login.php`, `pages/signup.php`, `pages/logout.php`

Header/Footer/Navbar are reused via `include/require`.

## Setup (XAMPP / WAMP)
1. Put the project folder inside `htdocs`.
2. Start **Apache** (no MySQL needed).
3. Open in browser (first run will create the SQLite DB automatically):
   - `http://localhost/greencart/index.php`

**Database files**
- SQLite DB: `sql/greencart.sqlite` (auto-created)
- Schema: `sql/schema_sqlite.sql` (auto-executed on first run)

## Notes
- After signup + login, the navbar shows **Add Product**.
- Add Product supports:
  - Image URL **or** image upload (JPG/PNG/WEBP)
- Uploads are saved to: `public/uploads/`
