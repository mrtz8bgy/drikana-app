<?php
namespace App\Http\Controllers\Admin\Origin;
use App\Http\Controllers\Controller;
use App\Models\OriginCertificate; use App\Models\Ownership; use App\Models\User; use App\Models\VendorStore;
use App\Models\AuditLog; use Illuminate\Http\Request;
class OwnershipController extends Controller {
    public function store(Request $request, OriginCertificate $certificate) {
        $d=$request->validate([
            'owned_by_type'=>'required|in:user,vendor_store',
            'user_id'=>'nullable|exists:users,id',
            'vendor_store_id'=>'nullable|exists:vendor_stores,id',
            'owned_by_name'=>'required|string',
            'acquired_at'=>'required|date',
            'acquisition_method'=>'required|string',
            'invoice_ref'=>'nullable|string',
        ]);
        $ownership = Ownership::create(array_merge($d,['origin_certificate_id'=>$certificate->id]));
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'ownership_assigned','record_type'=>Ownership::class,'record_id'=>$ownership->id,'old_values'=>null,'new_values'=>['certificate'=>$certificate->origin_id,'owner'=>$d['owned_by_name']]]);
        return back()->with('success','مالکیت ثبت شد');
    }
}
