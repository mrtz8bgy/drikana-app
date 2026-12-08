<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\Request;
class SettingController extends Controller {
    public function index() {
        $defaults=[
            'page_services'=>['خدمات تخصصی DRIKANA','pages'],
            'page_custom_order'=>['سفارش‌سازی اختصاصی زیورآلات','pages'],
            'page_about'=>['DRIKANA — تجربه‌ای لوکس از اصالت و ظرافت.','pages'],
            'contact_phone'=>['۰۲۱ ۹۱۰۰ ۱۲۳۴','contact'],
            'contact_email'=>['support@drikana.test','contact'],
            'contact_address'=>['تهران','contact'],
        ];
        foreach($defaults as $key=>[$value,$group]) Setting::firstOrCreate(['key'=>$key],['value'=>$value,'group'=>$group]);
        return view('admin.settings.index',['settings'=>Setting::orderBy('group')->orderBy('key')->get()]);
    }
    public function update(Request $request) {
        $request->validate(['settings'=>'required|array']);
        foreach ($request->input('settings',[]) as $key=>$value) { Setting::setValue($key,$value); }
        AuditService::log('setting.update','settings');
        return redirect(route('admin.settings.index'))->with('success','تنظیمات ذخیره شد.');
    }
}
