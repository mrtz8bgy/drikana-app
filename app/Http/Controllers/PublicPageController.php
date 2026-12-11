<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\IncidentReport;
use App\Models\OriginCertificate;
use App\Models\Setting;
use App\Models\Workshop;
use App\Models\User;
use App\Models\RepairOrder;
use App\Models\ProductionOrder;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function services()
    {
        return view('pages.services',['content'=>Setting::getValue('page_services','خدمات تخصصی طلا و جواهر DRIKANA')]);
    }

    public function customOrder()
    {
        return view('pages.custom-order',['content'=>Setting::getValue('page_custom_order','سفارش‌سازی اختصاصی زیورآلات')]);
    }

    public function about()
    {
        return view('pages.about',['content'=>Setting::getValue('page_about','DRIKANA — تجربه‌ای لوکس از اصالت و ظرافت.')]);
    }

    public function contact()
    {
        return view('pages.contact',[
            'phone'=>Setting::getValue('contact_phone','۰۲۱ ۹۱۰۰ ۱۲۳۴'),
            'email'=>Setting::getValue('contact_email','support@drikana.test'),
            'address'=>Setting::getValue('contact_address','تهران'),
        ]);
    }

    public function contactStore(Request $request)
    {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'email'=>'nullable|email|max:255',
            'phone'=>'nullable|string|max:30',
            'subject'=>'nullable|string|max:255',
            'message'=>'required|string|max:5000',
        ]);
        ContactMessage::create($data);
        return back()->with('success','پیام شما ثبت شد؛ تیم پشتیبانی در اسرع وقت پاسخ می‌دهد.');
    }

    public function certificateLookup()
    {
        return view('pages.certificate-lookup');
    }

    public function certificateLookupSearch(Request $request)
    {
        $data=$request->validate([
            'serial'=>'required|string|max:255',
        ]);
        $identifier=strtoupper(trim($data['serial']));
        $certificate=OriginCertificate::with(['product','category'])
            ->where('serial',$identifier)
            ->first()
            ?? OriginCertificate::with(['product','category'])
                ->where('origin_id',$identifier)
                ->first();
        $activeLostStolenReports=$certificate
            ? IncidentReport::where('origin_certificate_id',$certificate->id)
                ->whereIn('status',IncidentReport::PUBLIC_WARNING_STATUSES)
                ->latest('incident_date')
                ->get(['id','incident_type','incident_date','status'])
            : collect();

        $statusLabels=[
            'active'=>'فعال',
            'transferred'=>'منتقل‌شده',
            'retired'=>'غیرفعال',
            'lost'=>'گزارش مفقودی ثبت شده',
        ];

        return view('pages.certificate-lookup',[
            'certificate'=>$certificate,
            'searched'=>true,
            'statusLabel'=>$certificate ? ($statusLabels[$certificate->status] ?? 'ثبت‌شده') : null,
            'activeLostStolenReports'=>$activeLostStolenReports,
        ]);
    }

    public function repairRequest()
    {
        return view('pages.repair-request',[
            'workshops'=>Workshop::where('status','active')->orderBy('name')->get(),
            'technicians'=>User::whereIn('user_type',['admin','store-manager','customer'])->orderBy('name')->get(),
        ]);
    }

    public function repairStore(Request $request)
    {
        $d=$request->validate([
            'customer_name'=>'required|string|max:255',
            'customer_phone'=>'required|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'workshop_id'=>'nullable|exists:workshops,id',
            'service_location'=>'required|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'title'=>'required|string|max:255',
            'problem_description'=>'required|string|max:5000',
            'description'=>'nullable|string|max:5000',
            'customer_notes'=>'nullable|string|max:5000',
            'assigned_user_id'=>'nullable|exists:users,id',
            'images'=>'nullable|array|max:6',
            'images.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        if ($d['service_location']==='workshop' && empty($d['workshop_id'])) return back()->withInput()->withErrors(['workshop_id'=>'انتخاب کارگاه الزامی است.']);
        if ($d['service_location']==='customer' && empty($d['customer_address'])) return back()->withInput()->withErrors(['customer_address'=>'آدرس محل مشتری الزامی است.']);
        $images=[];
        if ($request->hasFile('images')) foreach ($request->file('images') as $image) $images[]=$image->store('repair-orders','public');
        $number='REP-'.now()->format('Y').'-'.str_pad(RepairOrder::count()+1,6,'0',STR_PAD_LEFT);
        RepairOrder::create(array_merge($d,[
            'repair_number'=>$number,
            'customer_id'=>auth()->id(),
            'status'=>'pending',
            'assessment_fee'=>0,
            'images'=>$images,
        ]));
        return back()->with('success','درخواست تعمیر ثبت شد؛ شماره پیگیری: '.$number);
    }

    public function productionRequest()
    {
        return view('pages.production-request',[
            'workshops'=>Workshop::where('status','active')->orderBy('name')->get(),
            'technicians'=>User::whereIn('user_type',['admin','store-manager','customer'])->orderBy('name')->get(),
        ]);
    }

    public function productionStore(Request $request)
    {
        $d=$request->validate([
            'customer_name'=>'required|string|max:255',
            'customer_phone'=>'required|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'workshop_id'=>'nullable|exists:workshops,id',
            'service_location'=>'required|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'title'=>'required|string|max:255',
            'description'=>'required|string|max:5000',
            'customer_notes'=>'nullable|string|max:5000',
            'assigned_user_id'=>'nullable|exists:users,id',
            'karat'=>'nullable|numeric',
            'weight'=>'nullable|numeric',
            'quantity'=>'required|integer|min:1',
            'images'=>'nullable|array|max:6',
            'images.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        if ($d['service_location']==='workshop' && empty($d['workshop_id'])) return back()->withInput()->withErrors(['workshop_id'=>'انتخاب کارگاه الزامی است.']);
        if ($d['service_location']==='customer' && empty($d['customer_address'])) return back()->withInput()->withErrors(['customer_address'=>'آدرس محل مشتری الزامی است.']);
        $images=[];
        if ($request->hasFile('images')) foreach ($request->file('images') as $image) $images[]=$image->store('production-orders','public');
        $number='PRD-'.now()->format('Y').'-'.str_pad(ProductionOrder::count()+1,6,'0',STR_PAD_LEFT);
        ProductionOrder::create(array_merge($d,[
            'order_number'=>$number,
            'customer_id'=>auth()->id(),
            'status'=>'pending',
            'estimated_cost'=>0,
            'images'=>$images,
        ]));
        return back()->with('success','سفارش ساخت ثبت شد؛ شماره پیگیری: '.$number);
    }
}
