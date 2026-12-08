<?php
namespace App\Http\Controllers\Admin\Production;
use App\Http\Controllers\Controller;
use App\Models\QcInspection; use App\Models\ProductionOrder; use App\Models\RepairOrder; use App\Models\User;
use Illuminate\Http\Request;
class QcController extends Controller {
    public function store(Request $request) {
        $d=$request->validate([
            'production_order_id'=>'nullable|exists:production_orders,id',
            'repair_order_id'=>'nullable|exists:repair_orders,id',
            'inspector_id'=>'required|exists:users,id',
            'inspection_type'=>'in:visual,dimensional,weight,karat,full',
            'result'=>'in:pending,passed,failed,rework',
            'notes'=>'nullable|string',
            'defects_found'=>'nullable|string',
            'certificate_issued'=>'boolean',
        ]);
        QcInspection::create($d);
        return back()->with('success','بررسی کنترل کیفیت ثبت شد');
    }
    public function update(Request $request, QcInspection $qc) {
        $d=$request->validate(['result'=>'sometimes|in:pending,passed,failed,rework','notes'=>'sometimes|string','certificate_issued'=>'sometimes|boolean']);
        $qc->update($d);
        return back()->with('success','بررسی کنترل کیفیت بروزرسانی شد');
    }
}
