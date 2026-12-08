<?php
namespace App\Http\Controllers\Admin\Origin;
use App\Http\Controllers\Controller;
use App\Models\OriginCertificate; use App\Models\OwnershipTransfer; use App\Models\User; use App\Models\VendorStore;
use App\Models\AuditLog; use Illuminate\Http\Request;
class TransferController extends Controller {
    public function store(Request $request, OriginCertificate $certificate) {
        $d=$request->validate([
            'transfer_type'=>'required|string',
            'from_user_id'=>'nullable|exists:users,id',
            'to_user_id'=>'nullable|exists:users,id',
            'from_store_id'=>'nullable|exists:vendor_stores,id',
            'to_store_id'=>'nullable|exists:vendor_stores,id',
            'price'=>'nullable|numeric',
            'document_ref'=>'nullable|string',
            'notes'=>'nullable|string',
        ]);
        $transfer = OwnershipTransfer::create(array_merge($d,['origin_certificate_id'=>$certificate->id,'transferred_at'=>now()]));
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'ownership_transferred','record_type'=>OwnershipTransfer::class,'record_id'=>$transfer->id,'old_values'=>null,'new_values'=>['certificate'=>$certificate->origin_id,'type'=>$d['transfer_type']]]);
        return back()->with('success','انتقال مالکیت ثبت شد');
    }
}
