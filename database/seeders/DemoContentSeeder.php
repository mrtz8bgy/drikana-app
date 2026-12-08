<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\IncidentReport;
use App\Models\Inventory;
use App\Models\OriginCertificate;
use App\Models\Ownership;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\RepairOrder;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorStore;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $gold = Category::firstOrCreate(
            ['slug' => 'gold-jewelry'],
            ['name' => 'طلا و جواهر', 'sort_order' => 1, 'is_active' => true]
        );
        $categories = [
            'rings' => Category::firstOrCreate(
                ['slug' => 'rings'],
                ['name' => 'انگشتر', 'parent_id' => $gold->id, 'sort_order' => 2, 'is_active' => true]
            ),
        ];

        foreach ([
            ['slug' => 'demo-necklaces', 'name' => 'گردنبند', 'sort_order' => 3],
            ['slug' => 'demo-bracelets', 'name' => 'دستبند', 'sort_order' => 4],
            ['slug' => 'demo-earrings', 'name' => 'گوشواره', 'sort_order' => 5],
        ] as $category) {
            $categories[$category['slug']] = Category::firstOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'parent_id' => $gold->id,
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        $customerRole = Role::where('slug', 'customer')->first();
        $customers = [];
        foreach ([
            ['name' => 'مشتری نمونه ۱', 'email' => 'demo.customer01@drikana.test'],
            ['name' => 'مشتری نمونه ۲', 'email' => 'demo.customer02@drikana.test'],
            ['name' => 'مشتری نمونه ۳', 'email' => 'demo.customer03@drikana.test'],
        ] as $customerData) {
            $customer = User::firstOrCreate(
                ['email' => $customerData['email']],
                [
                    'name' => $customerData['name'],
                    'password' => Str::random(48),
                    'user_type' => 'customer',
                    'status' => 'active',
                    'is_verified' => true,
                ]
            );
            if ($customerRole) {
                $customer->roles()->syncWithoutDetaching([$customerRole->id]);
            }
            CustomerAddress::firstOrCreate(
                ['user_id' => $customer->id, 'title' => 'نشانی نمونه'],
                [
                    'recipient_name' => $customer->name,
                    'phone' => '00000000000',
                    'postal_code' => '0000000000',
                    'address' => 'نشانی غیرواقعی؛ فقط برای نمایش اطلاعات نمونه',
                    'city' => 'تهران',
                    'province' => 'تهران',
                    'is_default' => true,
                ]
            );
            $customers[] = $customer;
        }

        $technician = User::firstOrCreate(
            ['email' => 'demo.technician@drikana.test'],
            [
                'name' => 'کارشناس نمونه تعمیرات',
                'password' => Str::random(48),
                'user_type' => 'store-manager',
                'status' => 'active',
                'is_verified' => true,
            ]
        );

        $vendor = Vendor::firstOrCreate(
            ['national_id' => 'DEMO-DRIKANA-1405'],
            ['name' => 'فروشنده نمونه DRIKANA', 'status' => 'active', 'commission_percent' => 5]
        );
        $store = VendorStore::firstOrCreate(
            ['slug' => 'drikana-demo-store'],
            [
                'vendor_id' => $vendor->id,
                'name' => 'فروشگاه نمونه DRIKANA',
                'description' => 'فروشگاه آزمایشی برای نمایش محصولات نمونه',
                'status' => 'active',
            ]
        );

        $productData = [
            [
                'slug' => 'demo-sapphire-ring-18k',
                'sku' => 'DRK-DEMO-RING-001',
                'title' => 'انگشتر طلای نگین‌دار ۱۸ عیار',
                'category' => 'rings',
                'weight' => 3.8,
                'price' => 24500000,
                'stock' => 8,
                'gemstone' => 'زیرکونیا',
                'dimensions' => 'سایز ۱۴',
                'colors' => ['زرد', 'سفید'],
                'short' => 'انگشتر ظریف طلای ۱۸ عیار با نگین تزئینی',
                'description' => 'انگشتر نمونه با طراحی کلاسیک، طلای ۱۸ عیار و نگین تزئینی زیرکونیا.',
                'care' => 'از تماس با مواد شوینده و عطر خودداری شود.',
                'variant' => ['sku' => 'DRK-DEMO-RING-001-14', 'size' => '۱۴', 'weight' => 3.8],
            ],
            [
                'slug' => 'demo-pearl-pendant-18k',
                'sku' => 'DRK-DEMO-NECK-001',
                'title' => 'گردنبند و آویز مرواریدی ۱۸ عیار',
                'category' => 'demo-necklaces',
                'weight' => 5.2,
                'price' => 41800000,
                'stock' => 5,
                'gemstone' => 'مروارید تزئینی',
                'dimensions' => 'طول زنجیر ۴۵ سانتی‌متر',
                'colors' => ['زرد'],
                'short' => 'گردنبند طلای ۱۸ عیار با آویز مرواریدی',
                'description' => 'گردنبند نمونه با زنجیر طلای ۱۸ عیار و آویز مرواریدی تزئینی.',
                'care' => 'پس از استفاده با پارچه نرم تمیز شود.',
                'variant' => ['sku' => 'DRK-DEMO-NECK-001-45', 'size' => '۴۵ سانتی‌متر', 'weight' => 5.2],
            ],
            [
                'slug' => 'demo-classic-bracelet-18k',
                'sku' => 'DRK-DEMO-BRAC-001',
                'title' => 'دستبند کلاسیک طلای ۱۸ عیار',
                'category' => 'demo-bracelets',
                'weight' => 7.1,
                'price' => 56900000,
                'stock' => 4,
                'gemstone' => null,
                'dimensions' => 'طول ۱۹ سانتی‌متر',
                'colors' => ['زرد', 'رزگلد'],
                'short' => 'دستبند زنجیری سبک و مناسب استفاده روزانه',
                'description' => 'دستبند نمونه با زنجیر کلاسیک از طلای ۱۸ عیار و قفل محکم.',
                'care' => 'برای جلوگیری از گره خوردن، جداگانه نگهداری شود.',
                'variant' => ['sku' => 'DRK-DEMO-BRAC-001-19', 'size' => '۱۹ سانتی‌متر', 'weight' => 7.1],
            ],
            [
                'slug' => 'demo-stud-earrings-18k',
                'sku' => 'DRK-DEMO-EARR-001',
                'title' => 'گوشواره میخی طلای ۱۸ عیار',
                'category' => 'demo-earrings',
                'weight' => 2.6,
                'price' => 19800000,
                'stock' => 10,
                'gemstone' => 'نگین تزئینی',
                'dimensions' => 'قطر تقریبی ۶ میلی‌متر',
                'colors' => ['زرد'],
                'short' => 'گوشواره میخی سبک با نگین تزئینی',
                'description' => 'گوشواره نمونه میخی از طلای ۱۸ عیار، مناسب استفاده روزانه و رسمی.',
                'care' => 'پیش از خواب و ورزش جدا شود و در جعبه نگهداری شود.',
                'variant' => ['sku' => 'DRK-DEMO-EARR-001-STD', 'size' => 'استاندارد', 'weight' => 2.6],
            ],
        ];

        $products = [];
        foreach ($productData as $item) {
            $product = Product::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'vendor_store_id' => $store->id,
                    'title' => $item['title'],
                    'sku' => $item['sku'],
                    'description' => $item['description'],
                    'short_description' => $item['short'],
                    'karat' => 18,
                    'weight' => $item['weight'],
                    'base_price' => $item['price'],
                    'stock_quantity' => $item['stock'],
                    'material' => 'طلای ۱۸ عیار',
                    'gemstone' => $item['gemstone'],
                    'dimensions' => $item['dimensions'],
                    'care_info' => $item['care'],
                    'colors' => $item['colors'],
                    'labor_fee_percent' => 7,
                    'profit_percent' => 7,
                    'status' => 'published',
                    'is_special' => true,
                    'is_featured' => true,
                ]
            );
            $variant = ProductVariant::firstOrCreate(
                ['sku' => $item['variant']['sku']],
                [
                    'product_id' => $product->id,
                    'size' => $item['variant']['size'],
                    'weight' => $item['variant']['weight'],
                    'price_override' => $item['price'],
                    'is_active' => true,
                ]
            );
            Inventory::firstOrCreate(
                ['variant_id' => $variant->id],
                ['quantity' => $item['stock'], 'reserved' => 0]
            );
            $products[$item['slug']] = ['product' => $product, 'variant' => $variant];
        }

        $certificateData = [
            [
                'key' => 'DEMO-CERT-1405-0001',
                'origin_id' => 'DRK-THR-000-018-DEMO01',
                'serial' => 'DEMO-SERIAL-1405-0001',
                'product' => 'demo-sapphire-ring-18k',
                'owner' => 0,
            ],
            [
                'key' => 'DEMO-CERT-1405-0002',
                'origin_id' => 'DRK-THR-000-018-DEMO02',
                'serial' => 'DEMO-SERIAL-1405-0002',
                'product' => 'demo-pearl-pendant-18k',
                'owner' => 1,
            ],
            [
                'key' => 'DEMO-CERT-1405-0003',
                'origin_id' => 'DRK-THR-000-018-DEMO03',
                'serial' => 'DEMO-SERIAL-1405-0003',
                'product' => 'demo-classic-bracelet-18k',
                'owner' => 2,
            ],
            [
                'key' => 'DEMO-CERT-1405-0004',
                'origin_id' => 'DRK-THR-000-018-DEMO04',
                'serial' => 'DEMO-SERIAL-1405-0004',
                'product' => 'demo-stud-earrings-18k',
                'owner' => 0,
            ],
        ];

        $certificates = [];
        foreach ($certificateData as $index => $item) {
            $product = $products[$item['product']]['product'];
            $variant = $products[$item['product']]['variant'];
            $certificate = OriginCertificate::firstOrCreate(
                ['origin_id' => $item['origin_id']],
                [
                    'serial' => $item['serial'],
                    'product_id' => $product->id,
                    'variant_id' => $variant->id,
                    'category_id' => $product->category_id,
                    'karat' => '18',
                    'weight' => $product->weight,
                    'status' => 'active',
                    'notes' => 'داده آزمایشی؛ این شناسنامه فاقد اعتبار حقوقی است.',
                    'manufacturer_name' => 'کارگاه نمونه DRIKANA',
                    'hallmark' => '۷۵۰ - نمونه آزمایشی',
                    'certificate_number' => $item['key'],
                    'manufacturing_date' => now()->subMonths(2)->toDateString(),
                ]
            );
            $owner = $customers[$item['owner']];
            Ownership::firstOrCreate(
                ['origin_certificate_id' => $certificate->id, 'user_id' => $owner->id],
                [
                    'owned_by_type' => 'user',
                    'owned_by_name' => $owner->name,
                    'acquired_at' => now()->subDays(30 + $index)->toDateString(),
                    'acquisition_method' => 'purchase',
                    'invoice_ref' => 'DEMO-INVOICE-1405-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                ]
            );
            $certificates[$item['key']] = $certificate;
        }

        $reports = [
            [
                'report_number' => 'LST-DEMO-1405-0001',
                'certificate' => 'DEMO-CERT-1405-0001',
                'owner' => 0,
                'incident_type' => 'stolen',
                'incident_date' => now()->subDays(12)->toDateString(),
                'description' => 'گزارش نمایشی سرقت انگشتر؛ اطلاعات این پرونده ساختگی است.',
                'value' => 24500000,
            ],
            [
                'report_number' => 'LST-DEMO-1405-0002',
                'certificate' => 'DEMO-CERT-1405-0002',
                'owner' => 1,
                'incident_type' => 'stolen',
                'incident_date' => now()->subDays(8)->toDateString(),
                'description' => 'گزارش نمایشی سرقت گردنبند؛ اطلاعات این پرونده ساختگی است.',
                'value' => 41800000,
            ],
            [
                'report_number' => 'LST-DEMO-1405-0003',
                'certificate' => 'DEMO-CERT-1405-0003',
                'owner' => 2,
                'incident_type' => 'lost',
                'incident_date' => now()->subDays(4)->toDateString(),
                'description' => 'گزارش نمایشی مفقودی دستبند؛ اطلاعات این پرونده ساختگی است.',
                'value' => 56900000,
            ],
        ];

        foreach ($reports as $item) {
            $reporter = $customers[$item['owner']];
            IncidentReport::firstOrCreate(
                ['report_number' => $item['report_number']],
                [
                    'origin_certificate_id' => $certificates[$item['certificate']]->id,
                    'reporter_id' => $reporter->id,
                    'incident_type' => $item['incident_type'],
                    'status' => 'pending_review',
                    'incident_date' => $item['incident_date'],
                    'incident_time' => '14:30:00',
                    'province' => 'تهران',
                    'city' => 'تهران',
                    'area' => 'محدوده نمونه',
                    'exact_address' => 'نشانی غیرواقعی؛ فقط برای نمایش اطلاعات نمونه',
                    'incident_description' => $item['description'],
                    'circumstances' => 'شرح ساختگی برای آزمایش گردش کار پنل.',
                    'last_seen_location' => 'مکان نمونه و غیرواقعی',
                    'approximate_value' => $item['value'],
                    'reporter_name' => $reporter->name,
                    'reporter_phone' => '00000000000',
                    'additional_notes' => 'داده دمو؛ گزارش پلیس یا مرجع قضایی واقعی وجود ندارد.',
                    'is_draft' => false,
                    'is_duplicate_check_passed' => false,
                ]
            );
        }

        $workshop = Workshop::firstOrCreate(
            ['code' => 'DEMO-WKS-001'],
            [
                'name' => 'کارگاه نمونه DRIKANA',
                'manager_name' => 'مسئول نمونه',
                'phone' => '00000000000',
                'address' => 'نشانی غیرواقعی؛ کارگاه نمونه برای نمایش پنل',
                'status' => 'active',
            ]
        );

        $repairData = [
            [
                'repair_number' => 'REP-DEMO-1405-0001',
                'customer' => 0,
                'certificate' => 'DEMO-CERT-1405-0001',
                'title' => 'تنظیم و تعمیر انگشتر نگین‌دار',
                'problem' => 'نیاز به بررسی و محکم‌کردن نگین تزئینی.',
                'status' => 'pending',
                'service_location' => 'workshop',
                'workshop_id' => $workshop->id,
                'repair_cost' => null,
                'days_until_due' => 5,
            ],
            [
                'repair_number' => 'REP-DEMO-1405-0002',
                'customer' => 1,
                'certificate' => 'DEMO-CERT-1405-0002',
                'title' => 'بررسی قفل گردنبند',
                'problem' => 'قفل گردنبند به‌درستی بسته نمی‌شود و نیاز به ارزیابی دارد.',
                'status' => 'assessment',
                'service_location' => 'customer',
                'workshop_id' => null,
                'repair_cost' => null,
                'days_until_due' => 3,
            ],
            [
                'repair_number' => 'REP-DEMO-1405-0003',
                'customer' => 2,
                'certificate' => 'DEMO-CERT-1405-0003',
                'title' => 'ترمیم زنجیر دستبند',
                'problem' => 'یک حلقه از زنجیر آسیب دیده و باید ترمیم شود.',
                'status' => 'in_repair',
                'service_location' => 'workshop',
                'workshop_id' => $workshop->id,
                'repair_cost' => 1200000,
                'days_until_due' => 2,
            ],
        ];

        foreach ($repairData as $index => $item) {
            $customer = $customers[$item['customer']];
            RepairOrder::firstOrCreate(
                ['repair_number' => $item['repair_number']],
                [
                    'workshop_id' => $item['workshop_id'],
                    'customer_id' => $customer->id,
                    'assigned_user_id' => $technician->id,
                    'origin_certificate_id' => $certificates[$item['certificate']]->id,
                    'title' => $item['title'],
                    'description' => 'سفارش نمونه برای نمایش و آزمایش بخش تعمیرات.',
                    'problem_description' => $item['problem'],
                    'status' => $item['status'],
                    'assessment_fee' => 0,
                    'repair_cost' => $item['repair_cost'],
                    'received_at' => now()->subDays(1 + $index)->toDateString(),
                    'completed_at' => null,
                    'due_date' => now()->addDays($item['days_until_due'])->toDateString(),
                    'customer_name' => $customer->name,
                    'customer_phone' => '00000000000',
                    'customer_address' => 'نشانی غیرواقعی؛ فقط برای نمایش اطلاعات نمونه',
                    'service_location' => $item['service_location'],
                    'scheduled_start' => now()->addDays(1)->toDateString(),
                    'scheduled_end' => now()->addDays($item['days_until_due'])->toDateString(),
                    'images' => null,
                    'customer_notes' => 'داده دمو؛ شماره تماس و نشانی واقعی ثبت نشده است.',
                ]
            );
        }
    }
}
