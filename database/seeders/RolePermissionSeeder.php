<?php
namespace Database\Seeders;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class RolePermissionSeeder extends Seeder {
    public function run(): void {
        $perms = [
            ['name'=>'مشاهده داشبورد','slug'=>'dashboard.view','module'=>'dashboard'],
            ['name'=>'مدیریت کاربران','slug'=>'user.manage','module'=>'identity'],
            ['name'=>'مدیریت نقش‌ها','slug'=>'role.manage','module'=>'access-control'],
            ['name'=>'مدیریت مجوزها','slug'=>'permission.manage','module'=>'access-control'],
            ['name'=>'مدیریت تنظیمات','slug'=>'setting.manage','module'=>'settings'],
            ['name'=>'مشاهده گزارش‌ها','slug'=>'report.view','module'=>'reports'],
            ['name'=>'مدیریت مقالات','slug'=>'article.manage','module'=>'content'],
            ['name'=>'مشاهده لاگ ممیزی','slug'=>'audit.view','module'=>'audit'],
            ['name'=>'مشاهده گزارش‌های مفقودی و مسروقه','slug'=>'lost-stolen.view','module'=>'lost-stolen'],
            ['name'=>'ثبت گزارش مفقودی یا سرقت','slug'=>'lost-stolen.create','module'=>'lost-stolen'],
            ['name'=>'ویرایش گزارش‌های خود','slug'=>'lost-stolen.edit-own','module'=>'lost-stolen'],
            ['name'=>'ویرایش تمام گزارش‌ها','slug'=>'lost-stolen.edit-all','module'=>'lost-stolen'],
            ['name'=>'بررسی و تأیید گزارش‌ها','slug'=>'lost-stolen.review','module'=>'lost-stolen'],
            ['name'=>'تأیید نهایی گزارش‌ها','slug'=>'lost-stolen.approve','module'=>'lost-stolen'],
            ['name'=>'رد گزارش‌ها','slug'=>'lost-stolen.reject','module'=>'lost-stolen'],
            ['name'=>'مشاهده پیوست‌ها','slug'=>'lost-stolen.attachments.view','module'=>'lost-stolen'],
            ['name'=>'بارگذاری پیوست‌ها','slug'=>'lost-stolen.attachments.upload','module'=>'lost-stolen'],
            ['name'=>'حذف پیوست‌ها','slug'=>'lost-stolen.attachments.delete','module'=>'lost-stolen'],
            ['name'=>'جستجوی اشیای قیمتی','slug'=>'lost-stolen.search','module'=>'lost-stolen'],
            ['name'=>'مشاهده اطلاعات حساس','slug'=>'lost-stolen.view-sensitive','module'=>'lost-stolen'],
            ['name'=>'صادرات گزارش‌ها','slug'=>'lost-stolen.export','module'=>'lost-stolen'],
            ['name'=>'بستن پرونده‌ها','slug'=>'lost-stolen.close','module'=>'lost-stolen'],
            ['name'=>'باز開業 پرونده‌ها','slug'=>'lost-stolen.reopen','module'=>'lost-stolen'],
            ['name'=>'نادیده‌گرفتن هشدار انتقال مالکیت','slug'=>'lost-stolen.transfer-override','module'=>'lost-stolen'],
            ['name'=>'مدیریت تنظیمات ماژول','slug'=>'lost-stolen.manage-settings','module'=>'lost-stolen'],
        ];
        foreach ($perms as $p) {
            Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }
        $roles = [
            ['name' => 'مدیر کل','slug' => 'super-admin','description' => 'دسترسی کامل سامانه','is_system' => true],
            ['name' => 'مدیر فروشگاه','slug' => 'store-manager','description' => 'عملیات فروشگاه','is_system' => true],
            ['name' => 'مشتری','slug' => 'customer','description' => 'مشتری فروشگاه','is_system' => true],
            ['name' => 'فروشنده','slug' => 'vendor','description' => 'مدیریت فروش و کیف پول فروشنده','is_system' => true],
            ['name' => 'سازنده','slug' => 'maker','description' => 'اجرای سفارش‌های ساخت و کیف پول سازنده','is_system' => true],
            ['name' => 'تعمیرکار','slug' => 'repairer','description' => 'اجرای سفارش‌های تعمیر و کیف پول تعمیرکار','is_system' => true],
        ];
        foreach ($roles as $r) {
            Role::firstOrCreate(['slug' => $r['slug']], $r);
        }
        $adminRole = Role::where('slug', 'super-admin')->first();
        $adminRole->permissions()->sync(Permission::pluck('id')->all());
        $customerRole = Role::where('slug', 'customer')->first();
        $dashboardPerm = Permission::where('slug', 'dashboard.view')->first();
        $lostViewPerm = Permission::where('slug', 'lost-stolen.view')->first();
        $lostCreatePerm = Permission::where('slug', 'lost-stolen.create')->first();
        $lostEditOwnPerm = Permission::where('slug', 'lost-stolen.edit-own')->first();
        $customerRole->permissions()->sync(array_filter([
            $dashboardPerm?->id,
            $lostViewPerm?->id,
            $lostCreatePerm?->id,
            $lostEditOwnPerm?->id,
        ]));
        $admin = User::firstOrCreate(['email' => 'admin@drikana.test'], [
            'name' => 'مدیر کل DRIKANA',
            'password' => Hash::make('password'),
            'mobile' => '09120000000',
            'user_type' => 'admin',
            'status' => 'active',
            'is_verified' => true,
        ]);
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);
        $customer = User::firstOrCreate(['email' => 'customer@drikana.test'], [
            'name' => 'مشتری نمونه',
            'password' => Hash::make('password'),
            'mobile' => '09121111111',
            'user_type' => 'customer',
            'status' => 'active',
        ]);
        $customer->roles()->syncWithoutDetaching([$customerRole->id]);
    }
}
