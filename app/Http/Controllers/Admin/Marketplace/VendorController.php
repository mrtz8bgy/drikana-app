<?php
namespace App\Http\Controllers\Admin\Marketplace;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class VendorController extends Controller {
    public function index() { $vendors=Vendor::with('user','stores')->paginate(15); return view('admin.marketplace.vendors.index', compact('vendors')); }
    public function create() { return view('admin.marketplace.vendors.create',['users'=>User::orderBy('name')->get()]); }
    public function store(Request $request) {
        $data=$request->validate(['name'=>'required|string|max:255','national_id'=>'nullable|string|max:20','status'=>'required|in:pending,active,suspended','commission_percent'=>'required|numeric|min:0|max:100','user_id'=>'nullable|exists:users,id']);
        Vendor::create($data);
        return redirect()->route('marketplace.vendors.index')->with('success','فروشنده ثبت شد.');
    }
    public function edit(Vendor $vendor) { return view('admin.marketplace.vendors.edit',['vendor'=>$vendor,'users'=>User::orderBy('name')->get()]); }
    public function update(Request $request, Vendor $vendor) {
        $data=$request->validate(['name'=>'required|string|max:255','national_id'=>'nullable|string|max:20','status'=>'required|in:pending,active,suspended','commission_percent'=>'required|numeric|min:0|max:100','user_id'=>'nullable|exists:users,id']);
        $vendor->update($data);
        return redirect()->route('marketplace.vendors.index')->with('success','فروشنده به‌روزرسانی شد.');
    }
    public function destroy(Vendor $vendor) {
        $vendor->delete();
        return redirect()->route('marketplace.vendors.index')->with('success','فروشنده حذف شد.');
    }
}
