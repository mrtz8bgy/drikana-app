<?php
namespace App\Http\Controllers\Admin\Origin;
use App\Http\Controllers\Controller;
use App\Models\OriginCertificate; use App\Models\Product; use App\Models\ProductVariant;
use App\Models\Ownership; use App\Models\AuditLog; use App\Models\Category; use App\Models\User; use App\Models\VendorStore;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;
class CertificateController extends Controller {
    public function index(Request $request) {
        $certs = OriginCertificate::with('product','variant','category','ownerships')
            ->when($request->filled('q'),function($query) use($request){
                $q=$request->q;
                $query->where(function($sub) use($q){
                    $sub->where('origin_id','like','%'.$q.'%')
                        ->orWhere('serial','like','%'.$q.'%')
                        ->orWhere('certificate_number','like','%'.$q.'%')
                        ->orWhereHas('product',fn($product)=>$product->where('title','like','%'.$q.'%'));
                });
            })
            ->latest()->paginate(15)->withQueryString();
        return view('admin.origin.certificates.index', compact('certs'));
    }
    public function create() {
        $products = Product::where('status','published')->get();
        $categories = Category::where('is_active',true)->orderBy('sort_order')->get();
        $users = User::orderBy('name')->get();
        $stores = VendorStore::where('status','active')->orderBy('name')->get();
        return view('admin.origin.certificates.create', compact('products','categories','users','stores'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'product_id'=>'nullable|exists:products,id',
            'variant_id'=>'nullable|exists:product_variants,id',
            'category_id'=>'nullable|exists:categories,id',
            'city_code'=>'required|string|size:3',
            'workshop'=>'required|integer|min:1',
            'category'=>'required|integer|min:1',
            'karat'=>'nullable|string',
            'weight'=>'nullable|numeric',
            'notes'=>'nullable|string',
            'manufacturer_name'=>'nullable|string|max:255',
            'hallmark'=>'nullable|string|max:255',
            'certificate_number'=>'nullable|string|max:255',
            'manufacturing_date'=>'nullable|date',
            'owned_by_type'=>'required|in:user,vendor_store',
            'user_id'=>'nullable|exists:users,id',
            'vendor_store_id'=>'nullable|exists:vendor_stores,id',
            'owned_by_name'=>'nullable|string|max:255',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $imagePath=null;
        if ($request->hasFile('image')) {
            $imagePath=$request->file('image')->store('origin-certificates','public');
        }
        $originId = OriginCertificate::generateOriginId($d['city_code'],$d['workshop'],$d['category']);
        $cert = OriginCertificate::create([
            'origin_id'=>$originId,'serial'=>$originId,
            'product_id'=>$d['product_id']??null,'variant_id'=>$d['variant_id']??null,
            'category_id'=>$d['category_id']??null,
            'karat'=>$d['karat']??null,'weight'=>$d['weight']??0,'status'=>'active','notes'=>$d['notes']??null,
            'image_path'=>$imagePath,
            'manufacturer_name'=>$d['manufacturer_name']??null,
            'hallmark'=>$d['hallmark']??null,
            'certificate_number'=>$d['certificate_number']??null,
            'manufacturing_date'=>$d['manufacturing_date']??null,
        ]);
        $ownerName=$d['owned_by_name']??null;
        if ($d['owned_by_type']==='user' && !empty($d['user_id'])) {
            $ownerName=$ownerName ?: User::find($d['user_id'])?->name;
        }
        if ($d['owned_by_type']==='vendor_store' && !empty($d['vendor_store_id'])) {
            $ownerName=$ownerName ?: VendorStore::find($d['vendor_store_id'])?->name;
        }
        if (!empty($ownerName)) {
            Ownership::create([
                'origin_certificate_id'=>$cert->id,
                'owned_by_type'=>$d['owned_by_type'],
                'user_id'=>$d['owned_by_type']==='user' ? ($d['user_id']??null) : null,
                'vendor_store_id'=>$d['owned_by_type']==='vendor_store' ? ($d['vendor_store_id']??null) : null,
                'owned_by_name'=>$ownerName,
                'acquired_at'=>$d['manufacturing_date']??now()->toDateString(),
                'acquisition_method'=>'manufacture',
            ]);
        }
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'origin_certificate_created','record_type'=>OriginCertificate::class,'record_id'=>$cert->id,'old_values'=>null,'new_values'=>['origin_id'=>$originId]]);
        return redirect()->route('origin.certificates.show',$cert)->with('success','شماره شناسانه ایجاد شد: '.$originId);
    }
    public function show(OriginCertificate $certificate) {
        $certificate->load('ownerships.user','ownerships.store','transfers.fromUser','transfers.toUser','transfers.fromStore','transfers.toStore');
        $incidentReports=$certificate->incidentReports()->with('reporter')->latest()->get();
        $currentOwner = $certificate->currentOwner();
        $users=User::orderBy('name')->get();
        $stores=VendorStore::orderBy('name')->get();
        return view('admin.origin.certificates.show', compact('certificate','currentOwner','users','stores','incidentReports'));
    }
    public function pdf(OriginCertificate $certificate) {
        $certificate->load('product','variant','category','ownerships.user','ownerships.store','transfers');
        $pdf = new Mpdf([
            'mode'=>'utf-8',
            'format'=>'A4',
            'orientation'=>'P',
            'margin_left'=>16,
            'margin_right'=>16,
            'margin_top'=>20,
            'margin_bottom'=>20,
            'default_font'=>'dejavusans',
            'tempDir'=>sys_get_temp_dir(),
        ]);
        $pdf->SetDirectionality('rtl');
        $pdf->autoScriptToLang = true;
        $pdf->autoLangToFont = true;
        $pdf->SetTitle('گواهی شناسنامه دیجیتال '.$certificate->origin_id);
        $pdf->WriteHTML(view('admin.origin.certificates.pdf',compact('certificate'))->render());
        $content = $pdf->Output('',Destination::STRING_RETURN);

        return response($content,200,[
            'Content-Type'=>'application/pdf',
            'Content-Disposition'=>'attachment; filename="shenasname-'.$certificate->origin_id.'.pdf"',
        ]);
    }
}
