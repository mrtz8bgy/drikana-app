# DRIKANA — Jewelry Management System

سیستم مدیریت طلا و جواهر DRIKANA — یک پلتفرم تجارت الکترونیک و مدیریت دارایی‌های值voll باPEER Laravel 12.

## 📋 بررسی کلی

DRIKANA یک سیستم جامع برای مدیریت فروشگاه طلا و جواهر است که شامل:

- **ثبت و رهگیری کالاهای طلا و جواهر** با شناسنامه دیجیتال (Origin Certificate)
- **مدیریت تولید و تعمیرات** (ورشة تولید و تعمیرات)
- **مدیریت مفقودی و مسروقه** (گزارش‌های Incident)
- **تولید محتوای با هوش مصنوعی (AI)**
- **مدیریت سازمان‌ها و مجوزهای دسترسی بخش‌ای**
- **شبیه‌ساز API خارجی (Mock Adapter)** برای پلیس، بانک مرکزی و اصناف
- **مدیریت اسلایدر سایت**
- **سیستم RBAC قابل تنظیم**
- **ثبتović حساس (Audit Logging)**

---

## 🛠️ stack فنی

| لایه | تکنولوژی |
|------|----------|
| فریم‌ورک | Laravel 12 |
| PHP | 8.2+ |
| دیتابیس | MySQL 8 (توسعه با SQLite برای تست) |
| گ renewed | Blade + CSS سفارشی + Vanilla JS |
| استایل | RTL (فارسی)، Dark & Light تم |
| تست | PHPUnit |
|راه‌اندازی | Vite (Tailwind CSS) |

**محدودیت‌ها:** هیچ فریم‌ورک SPA (Vue/React) استفاده نشده است. تمام صفحات سمت سرور رندر می‌شوند (SSR).

---

## 🚀 نصب و راه‌اندازی

### پیش‌نیازها

- PHP 8.2+
- Composer
- MySQL 8 (برای محیط تولید)
- Node.js & NPM (برای.assetها)

### مراحل نصب

```bash
# کلون storingthe repository
cd /home/user/DRIKANA/drikana-app

# نصب وابستگی‌های PHP
composer install

# نصب وابستگی‌های JavaScript
npm install

# کپی فایل محیط
cp .env.example .env

# تولید کلید برنامه
php artisan key:generate

# ایجاد دیتابیس و seeding
php artisan migrate:fresh --seed

# لینک کردن storage
php artisan storage:link

# ساخت assetها
npm run build

# سرور توسعه
php artisan serve
```

### متغیرهای محیطی مهم (.env)

```env
APP_NAME=DRIKANA
APP_ENV=production
APP_DEBUG=false
APP_URL=https://drikana.test

BCRYPT_ROUNDS=12

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=drikana
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
```

---

## 📊 فازهای تکمیل‌شده

### فاز ۱–۷: temel سیستم
- مدیریت محصولات و بازارچه
- سیستم سفارش و سبد خرید
- حسابداری و گزارشات
- تولید و تعمیرات
- شناسنامه کالا (Origin Certificate)
- انتقال مالکیت
- لاگović حساس (Audit Log)

### فاز ۸: سیستم مفقودی و مسروقه (Lost & Stolen)
- ۷ جدول دیتابیس: `incident_reports`, `attachments`, `status_histories`, `reviews`, `locations`, `access_logs`, `notifications`
- ۷ مدل Eloquent
- ۳ کنترلر (ادمین، پیوست، بررسی)
- ۱۸ مجوز `lost-stolen.*`
- voorkه گزارش تکراری
- voorkه انتقال مالکیت هنگام گزارش فعال
- workflow وضعیت: `pending_review` → `internal_approved` / `rejected`

### فاز ۹: سازمان‌ها و Mock Adapter
- مدیریت سازمان‌ها (پلیس، بانک مرکزی، اصناف طلا و جواهر، دیگر)
- دسترسی بخش‌ای (section-based access) برای هر سازمان
- Mock Adapter با ۳ آداپتور: پلیس، بانک مرکزی، اصناف
- لاگ صداهای Mock Adapter
- totalmente Mock — تا ارائه API رسمی معتبر نیست

### فاز ۱۰: تولید محتوای AI
- تولید مقاله با ۳ Provayder Mock (OpenAI, Anthropic, Gemini)
- علامت‌گذاری `is_ai_generated` برای هر مقاله AI
- Disclaimer AI در بدنه هر مقاله
-禁止 guessing وزن، قیراط، قیمت، شماره شناسنامه، اصالت، مالک
- لاگ تولید محتوای در `ai_content_logs`
- 8 تست المسرën

### فاز ۱۱: اسلایدر سایت
- مدیریت اسلایدر از پنل ادمین (CRUD کامل)
- آپلود تصویر با اعتبارسنجی نوع و اندازه
- نمایش اسلایدر در صفحه اصلی
- دکمه‌های ناوبری dots
- responsive (دسکتاپ ۳۲۰px، موبایل ۲۰۰px)

### فاز ۱۲: امنیت، استراتژی تست و استقرار
- **Security Headers middleware**: X-Content-Type-Options, X-Frame-Options, X-XSS-Protection, Referrer-Policy, Content-Security-Policy, Strict-Transport-Security
- **Rate Limiting**: لاگین (۵ در دقیقه)، ثبت‌نام (۳ در دقیقه)، Mock Adapter (۳۰ در دقیقه)
- **حذف هدر X-Powered-By**
- **CSRF preservation** روی تمام Route‌های POST
- 101 تست المسرën (۰ خطا)

### فاز ۱۳: کیف پول و تسویهٔ مارکت‌پلیس
- حساب‌های فروشنده، سازنده و تعمیرکار از بخش کاربران تعریف می‌شوند؛ نقش عملیاتی هر حساب یکتا است.
- درآمد سفارش ساخت (`final_cost`) و سفارش تعمیر (مجموع هزینهٔ ارزیابی و تعمیر) پس از تحویل و تأیید پرداخت به کیف پول فرد مسئول واریز می‌شود.
- پنل کیف پول و برداشت مشترک این همکاران: `/vendor/wallet`.
- کمیسیون سراسری (پیش‌فرض ۵٪) از پنل مالی ادمین تنظیم می‌شود و نرخ هر سفارش ذخیره می‌شود.
- هنگام پرداخت موفق سفارش، سهم فروشنده به کیف پول و کمیسیون پلتفرم به دفتر کمیسیون ثبت می‌شود؛ هزینهٔ ارسال جزو مبنای کمیسیون نیست.
- فروشندهٔ متصل به حساب کاربری فعال می‌تواند برداشت ثبت کند؛ موجودی هنگام ثبت رزرو و پس از تأیید ادمین به‌صورت دستی واریز می‌شود.
- رد برداشت، مبلغ رزروشده را به کیف پول برمی‌گرداند. استرداد سفارش، درآمد و کمیسیون را معکوس می‌کند و برداشت‌های باز همان فروشنده را لغو می‌کند.
- شارژ دستی کیف پول در دسترس نیست؛ موجودی فقط از فروش ایجاد می‌شود.
- پنل ادمین: `/admin/marketplace/finance`؛ پنل فروشنده: `/vendor/wallet`.
- پرداخت سایت فعلاً mock است و برای تسویهٔ واقعی باید درگاه پرداخت و تأیید callback آن متصل شود.
- برای ساخت جداول جدید: `php artisan migrate`.

---

## 🗄️ schéma دیتابیس

جداول اصلی:

| جدول | توضیحات |
|-------|----------|
| `users` | کاربران سیستم |
| `roles` | نقش‌ها (RBAC) |
| `permissions` | مجوزها |
| `role_user` | پivot کاربر↔نقش |
| `permission_role` | پivot مجوز↔نقش |
| `organizations` | سازمان‌ها |
| `organization_user` | پivot کاربر↔سازمان |
| `organization_section_access` | دسترسی بخش‌ای سازمان‌ها |
| `article_categories` | دسته‌بندی مقالات |
| `articles` | مقالات (شامل فیلدهای AI) |
| `ai_content_logs` | لاگ تولید محتوای AI |
| `sliders` | اسلایدر سایت |
| `incident_reports` | گزارش‌های مفقودی و مسروقه |
| `incident_report_attachments` | پیوست‌های گزارش |
| `incident_report_status_histories` | تاریخچه وضعیت |
| `incident_report_reviews` | بررسی گزارش‌ها |
| `incident_report_locations` | مکان رویداد |
| `incident_report_access_logs` | لاگ دسترسی |
| `incident_report_notifications` | نوتیفیکیشن‌ها |
| `mock_adapter_logs` | لاگ صداهای Mock Adapter |
| `audit_logs` | لاگović حساس |
| `origin_certificates` | شناسنامه‌های کالا |
| `ownership_transfers` | انتقال مالکیت |

---

## 🔐 امنیت

### هدرهای امنیتی (Security Headers)

هر پاسخ شامل هدرهای زیر است:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: DENY`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Content-Security-Policy`
- `Strict-Transport-Security` (فقط در HTTPS/تولید)

### محدودیت نرخ (Rate Limiting)

| Endpoint | Limit | بر اساس |
|----------|-------|---------|
| لاگین | ۵ در دقیقه | IP + ایمیل |
| ثبت‌نام | ۳ در دقیقه | IP |
| Mock Adapter | ۳۰ در دقیقه | IP |
| API عمومی | ۶۰ در دقیقه | IP |

### سایر.featureهای امنیتی

- رمز عبور با bcrypt (۱۲ round)
- CSRF token روی تمام فرم‌های POST
- اعتبارسنجی ورودی (Validation)
- فرار از XSS از طریق Blade `{{ }}`
- جلوگیری از SQL Injection از طریق Eloquent (parameterized queries)
- اعتبارسنجی نوع و اندازه فایل آپلودی (max ۲ مگابایت، jpg/png/webp)
- لاگović تمام عملیات حساس در `audit_logs`

---

## 🧪 تست

### اجرای تمام تست‌ها

```bash
php artisan test
```

### نتایج اخیر

```
Tests:    4 risky, 101 passed (208 assertions)
Duration: 8.64s
```

### فایل‌های تست

| فایل | توضیحات |
|------|----------|
| `tests/Feature/SecurityTest.php` | هدرهای امنیتی، Rate Limiting، CSRF، RBAC |
| `tests/Feature/SliderTest.php` | CRUD اسلایدر، نمایش در صفحه اصلی |
| `tests/Feature/AIContentGenerationTest.php` | تولید مقاله AI، Disclaimer، proibit guessing |
| `tests/Feature/OrganizationIntegrationTest.php` | سازمان‌ها، Mock Adapter، دسترسی بخش‌ای |
| `tests/Feature/LostStolenTest.php` | گزارش‌های مفقودی و مسروقه |
| `tests/Feature/Phase4Test.php` تا `Phase7Test.php` | فازهای قبلی |
| `tests/Feature/RbacTest.php` | نقش‌ها و مجوزها |

---

## 📦 استقرار (Deployment)

### نیازمند سرور تولید

- PHP 8.2+ با اضافات: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`
- MySQL 8
- Composer
- Nginx یا Apache
- Redis (اختیاری برای cache/queue)

### فهرست استقرار

```bash
# ۱. کلون کد
git clone <repository> /var/www/drikana
cd /var/www/drikana

# ۲. نصب وابستگی‌ها (محیط تولید)
composer install --optimize-autoloader --no-dev
npm install && npm run build

# ۳. فایل محیط
cp .env.example .env
# تنظیم APP_ENV=production، APP_DEBUG=false، و کلید دیتابیس

# ۴. کلید برنامه
php artisan key:generate

# ۵. Migration
php artisan migrate --force

# ۶. لینک storage
php artisan storage:link

# ۷. کش config و route
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ۸. تنظیم مجوزها
chown -R www-data:www-data /var/www/drikana/storage
chown -R www-data:www-data /var/www/drikana/bootstrap/cache
```

### پیکربندی Nginc (نمونه)

```nginx
server {
    listen 80;
    server_name drikana.test;
    root /var/www/drikana/public;

    add_header X-Frame-Options "DENY" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 🎯 Non-negotiables (موارد.from非قابل.مذاکره)

| مورد | وضعیت |
|------|-------|
| Laravel 12 + PHP 8.2+ + MySQL 8 | ✅ |
| Blade + CSS + Vanilla JS (بدون SPA) | ✅ |
| RTL فارسی + تم تیره/روشن | ✅ |
| RBAC دینامیک | ✅ |
| ذخیره واقعی در دیتابیس (بدون mock فقط برای فنرهایت) | ✅ |
| audit logging روی عملیات حساس | ✅ |
| Mock Adapter فقط برای سازمان‌ها (تا API رسمی) | ✅ |
| AI محتوای labeled شده | ✅ |
| AI هرگز وزن/قیراط/قیمت/شناسه/اصالت/مالک را حدس نمی‌زند | ✅ |
| محصول نمونه AI وارد اینونتری واقعی نمی‌شود | ✅ |
| هر فاز قبل از شروع تست می‌شود | ✅ |

---

## 📁 ساختار دایرکتوری

```
drikana-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/Admin/       # کنترلرهای ادمین
│   │   ├── Controllers/Customer/    # کنترلرهای مشتری
│   │   ├── Middleware/              # SecurityHeaders, CheckRole, CheckPermission
│   │   └── Kernel.php
│   ├── Models/                      # Eloquent models
│   ├── Providers/AppServiceProvider.php  # Rate Limiter configuration
│   └── Services/
│       ├── AI/AIContentGeneratorService.php
│       └── MockAdapter/MockAdapterService.php
├── bootstrap/app.php                # تنظیمات Laravel 12 (Middleware, Security Headers)
├── database/
│   ├── migrations/                  # فایل‌های migration
│   └── seeders/                     # Seederهای اولیه
├── public/
│   ├── css/drikana.css             # سیستم طراحی DRIKANA
│   ├── js/drikana.js               # جاوااسکریپت (تغییر تم، نوتیفیکیشن)
│   └── images/                     # تصاویر (لوگو، اسلایدر، مقالات)
├── resources/
│   ├── views/
│   │   ├── admin/                  # vues مدیریت
│   │   ├── customer/               # vues مشتری
│   │   ├── layouts/app.blade.php   # 레이아웃 اصلی
│   │   └── home.blade.php          # صفحه اصلی
│   └── lang/                       # ترجمه‌ها (فارسی)
├── routes/web.php                  # تمام Routeها
├── tests/Feature/                  # تست‌های интеграcy
└── README.md
```

---

## 👤 اطلاعات تماس

- **برンド:** DRIKANA Jewelry
- **پشتیبانی:** ۰۲۱ ۹۱۰۰ ۱۲۳۴ (هر روز ۸ صبح تا ۱۲ شب)
- **ایمیل:** support@drikana.test

---

*آخرین به‌روزرسانی: ۸ دسامبر ۲۰۲۶*