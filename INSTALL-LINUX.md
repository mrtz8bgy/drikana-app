# نصب روی لینوکس
1. PHP 8.2+ (با اکستنشن‌های pdo_mysql, bcmath, mbstring, openssl, tokenizer, xml, ctype, json, fileinfo, zip, gd) + MySQL 8 + Composer + Nginx/Apache را نصب کنید.
2. `composer install` → کپی `.env.example` به `.env` و تنظیم MySQL → `php artisan key:generate` → `php artisan migrate:fresh --seed`
3. `php artisan serve --host=0.0.0.0 --port=8000` یا اتصال Nginx به public/
4. Cron: `* * * * * php artisan schedule:run` — Queue: `php artisan queue:work`
5. بکاپ روزانه دیتابیس و storage؛ نگهداری خارج از سرور؛ تست بازیابی دوره‌ای.
