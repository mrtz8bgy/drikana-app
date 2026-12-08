<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Services\AuditService;
use Illuminate\Http\Request;
class PermissionController extends Controller {
    public function index() { return view('admin.permissions.index',['permissions'=>Permission::orderBy('module')->orderBy('slug')->paginate(20)]); }
    public function store(Request $request) {
        $data = $request->validate(['name'=>'required|string|max:255','slug'=>'required|string|unique:permissions,slug|max:100','module'=>'nullable|string|max:100','description'=>'nullable|string']);
        $p = Permission::create($data); AuditService::log('permission.create','access-control',$p,null,$data);
        return redirect(route('admin.permissions.index'))->with('success','مجوز ایجاد شد.');
    }
}
