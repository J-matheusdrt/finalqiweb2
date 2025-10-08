Database setup (local XAMPP / phpMyAdmin)

1. Open phpMyAdmin (usually http://localhost/phpmyadmin) and create a new database named `taeky_moveis` (charset utf8mb4).

2. Import the SQL schema: `src/config/database.sql`.
   - In phpMyAdmin, select the `taeky_moveis` database, then go to Import and upload `src/config/database.sql`.

3. Alternatively you can run the migration script from a PHP CLI with:

```powershell
php migrate.php
```

Note: Windows PowerShell must have PHP in PATH for the `php` command to work. If you use XAMPP, run the PHP CLI from the XAMPP folder or use phpMyAdmin.

Files added/updated:
- `src/config/database.sql`: now includes `carts` and `cart_items` tables and sample products.
- `src/models/Cart.php`, `src/models/CartItem.php`: symbolic cart models with CRUD.
- `api/cart.php`: simple JSON API to add/update/delete/list items in the symbolic cart (session-based).

How to use the cart API (examples):
- Add item (POST): POST JSON {"product_id":1, "quantity":2} to `/api/cart.php?action=add`
- List items (GET): GET `/api/cart.php?action=items`
- Update (PUT): PUT `/api/cart.php?action=update` with body `id=...&quantity=...`
- Delete (DELETE): DELETE `/api/cart.php?action=delete` with body `id=...`

If you want, I can also add a small UI page to test the cart interactions from the browser.
