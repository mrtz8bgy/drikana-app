<?php
namespace App\Http\Controllers\Admin\Discounts;
use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
class DiscountController extends Controller {
    public function index(Request $request) {
        $discounts = Discount::latest()->paginate(15);
        return view('admin.discounts.index', compact('discounts'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'code'=>'required|string|unique:discounts','title'=>'required|string','type'=>'in:percent,fixed',
            'value'=>'required|numeric|min:0','min_order'=>'nullable|numeric','max_discount'=>'nullable|numeric',
            'starts_at'=>'nullable|date','expires_at'=>'nullable|date','usage_limit'=>'nullable|integer|min:1','is_active'=>'boolean'
        ]);
        Discount::create($d);
        return back()->with('success','کد تخفیف ثبت شد');
    }
    public function update(Request $request, Discount $discount) {
        $d=$request->validate(['title'=>'sometimes|string','type'=>'sometimes|in:percent,fixed','value'=>'sometimes|numeric|min:0','is_active'=>'sometimes|boolean']);
        $discount->update($d);
        return back()->with('success','کد تخفیف بروزرسانی شد');
    }
    public function destroy(Discount $discount) { $discount->delete(); return back()->with('success','کد تخفیف حذف شد'); }
}
