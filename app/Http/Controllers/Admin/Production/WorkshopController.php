<?php
namespace App\Http\Controllers\Admin\Production;
use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\Http\Request;
class WorkshopController extends Controller {
    public function index(Request $request) {
        $workshops = Workshop::latest()->paginate(15);
        return view('admin.production.workshops.index', compact('workshops'));
    }
    public function store(Request $request) {
        $d=$request->validate(['name'=>'required|string','code'=>'required|string|unique:workshops','manager_name'=>'nullable|string','phone'=>'nullable|string','address'=>'nullable|string','status'=>'in:active,inactive,maintenance']);
        Workshop::create($d);
        return back()->with('success',' کارگاه ثبت شد');
    }
    public function update(Request $request, Workshop $workshop) {
        $d=$request->validate(['name'=>'sometimes|string','code'=>'sometimes|string|unique:workshops,code,'.$workshop->id,'status'=>'sometimes|in:active,inactive,maintenance']);
        $workshop->update($d);
        return back()->with('success',' کارگاه بروزرسانی شد');
    }
    public function destroy(Workshop $workshop) { $workshop->delete(); return back()->with('success',' کارگاه حذف شد'); }
}
