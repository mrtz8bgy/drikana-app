# نصب روی ویندوز / XAMPP
1. XAMPP را نصب و Apache + MySQL را روشن کنید. PHP 8.2+ و Composer را نصب کنید.
2. پروژه را در htdocs/drikana قرار دهید.
3. در MySQL دیتابیس `drikana` بسازید.
4. `.env` را از `.env.example` کپی کنید و DB_CONNECTION=mysql و مشخصات دیتابیس را وارد کنید.
5. دستورات: `composer install` → `php artisan key:generate` → `php artisan migrate:fresh --seed` → `php artisan serve`
6. ورود: admin@drikana.test / password
