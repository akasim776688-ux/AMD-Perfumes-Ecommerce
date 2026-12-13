AMD PERFUMES LARAVEL COMPLETION PATCH
=====================================

BACKUP FIRST:
Copy E:\xampp\htdocs\amd-perfumes to a backup folder before installing.

INSTALL:
1. Extract this ZIP.
2. Copy the contents of the extracted folder (app, routes, resources, public) into:
   E:\xampp\htdocs\amd-perfumes
3. Merge folders and replace files when Windows asks.
4. Do NOT replace .env, database, bootstrap, vendor, or composer files.
5. Ensure .env has:
   CACHE_STORE=file
   SESSION_DRIVER=file
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=amd_perfumes
   DB_USERNAME=root
   DB_PASSWORD=
6. Run:
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan route:list
   php artisan serve

URLS:
Store: http://127.0.0.1:8000
Cart: http://127.0.0.1:8000/cart
Checkout: http://127.0.0.1:8000/checkout
Customer login: http://127.0.0.1:8000/login
Customer register: http://127.0.0.1:8000/register
Admin login: http://127.0.0.1:8000/admin/login

ADMIN:
Admin login checks the existing admins table. Use the email/password already configured in that table.
Do not assume or use a default password. If you do not know the password, reset it deliberately using a PHP password hash.

DATABASE:
This patch uses the supplied original SQL schema and Laravel query builder. It does not run migrations or alter/drop tables.
Order checkout uses a transaction, validates stock, saves order and order_items, and decrements stock.
Admin cancellation restores stock; reopening a cancelled order checks stock before deducting it again.
Product deletion is a soft deactivation (status=inactive), preserving historical order data.

LIMITATIONS / CHECKS:
- This is a conversion patch for the provided schema, not a fully audited production deployment.
- Customer login/register and cart/checkout are implemented with Laravel sessions.
- Payment is Cash on Delivery only.
- Test with a low-priced test product/order before real use.
- If your local database schema has been modified from the supplied SQL, copy the exact error before making schema changes.
