AMD PERFUMES - LARAVEL FRONTEND RESTORE PATCH

This patch restores the supplied original AMD Perfumes storefront styling and homepage structure in Laravel Blade.
It copies the original assets and CSS from the uploaded PHP project.

INSTALL:
1. Back up E:\xampp\htdocs\amd-perfumes first.
2. Extract this ZIP.
3. Copy the contents of the extracted amd_laravel_frontend_restore folder into:
   E:\xampp\htdocs\amd-perfumes
   Allow merging folders and replacing app/Http/Controllers/ProductController.php and routes/web.php.
4. Confirm .env has CACHE_STORE=file and SESSION_DRIVER=file.
5. In PowerShell:
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan serve
6. Open http://127.0.0.1:8000

NOTES:
- Existing MySQL tables/data are not modified.
- This patch uses DB query builder and matches the supplied SQL schema (products has created_at but no updated_at).
- Product images are copied to public/assets/... and the CSS path is preserved.
- This is the storefront restoration only. Cart/auth/admin actions are not yet wired into Laravel.
- If your actual products table differs from the supplied SQL, send the exact SQL error; do not run migrate:fresh.
