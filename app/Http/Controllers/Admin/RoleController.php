<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Services\AuditService;
use Illuminate\Http\Request;
class RoleController extends Controller {
    public function index() { return view('admin.roles.index',['roles'=>Role::with('permissions')->latest()->paginate(15)]); }
    public function create() { return view('admin.roles.create',['permissions'=>Permission::orderBy('module')->orderBy('slug')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['name'=>'required|string|max:255','slug'=>'required|string|unique:roles,slug|max:100','description'=>'nullable|string','permissions'=>'nullable|array']);
        $role = Role::create($data);
        $role->permissions()->sync($request->input('permissions',[]));
        AuditService::log('role.create','access-control',$role,null,$data);
        return redirect(route('admin.roles.index'))->with('success','نقش ایجاد شد.');
    }
    public function edit(Role $role) { return view('admin.roles.edit',['role'=>$role,'permissions'=>Permission::orderBy('module')->orderBy('slug')->get()]); }
    public function update(Request $request, Role $role) {
        $data = $request->validate(['name'=>'required|string|max:255','description'=>'nullable|string','permissions'=>'nullable|array']);
        $old = $role->toArray(); $role->update($data); $role->permissions()->sync($request->input('permissions',[]));
        AuditService::log('role.update','access-control',$role,$old,$data);
        return redirect(route('admin.roles.index'))->with('success','نقش به‌روزرسانی شد.');
    }
    public function destroy(Role $role) {
        if ($role->users()->exists()) return back()->withErrors(['role'=>'نقشی که کاربر فعال دارد قابل حذف نیست.']);
        AuditService::log('role.delete','access-control',$role);
        $role->delete(); return redirect(route('admin.roles.index'))->with('success','نقش حذف شد.');
    }
}
