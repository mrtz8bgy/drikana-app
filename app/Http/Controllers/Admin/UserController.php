<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller {
    public function index(Request $request) {
        $users = User::with('roles')->when($request->filled('q'),fn($q)=>$q->where('name','like','%'.$request->q.'%')->orWhere('email','like','%'.$request->q.'%'))->latest()->paginate(15)->withQueryString();
        return view('admin.users.index',['users'=>$users]);
    }
    public function edit(User $user) { return view('admin.users.edit',['user'=>$user,'roles'=>Role::all()]); }
    public function create() { return view('admin.users.create',['roles'=>Role::all()]); }
    public function store(Request $request) {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'mobile'=>'nullable|string|max:20|unique:users,mobile',
            'national_code'=>'nullable|string|max:20',
            'password'=>'required|string|min:8',
            'user_type'=>'required|in:admin,store-manager,customer',
            'status'=>'required|in:active,suspended',
            'roles'=>'nullable|array',
        ]);
        $data['password']=Hash::make($data['password']);
        $data['is_verified']=$request->boolean('is_verified');
        $roles=$data['roles']??[];
        unset($data['roles']);
        $user=User::create($data);
        $user->roles()->sync($roles);
        AuditService::log('user.create','identity',$user);
        return redirect()->route('admin.users.index')->with('success','کاربر جدید با موفقیت ایجاد شد.');
    }
    public function show(User $user) {
        $user->load('roles','organizations','orders');
        return view('admin.users.show',compact('user'));
    }
    public function update(Request $request, User $user) {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email,'.$user->id,
            'mobile'=>'nullable|string|max:20|unique:users,mobile,'.$user->id,
            'national_code'=>'nullable|string|max:20',
            'password'=>'nullable|string|min:8',
            'user_type'=>'required|in:admin,store-manager,customer',
            'status'=>'required|in:active,suspended',
            'roles'=>'nullable|array',
        ]);
        $roles=$data['roles']??[];
        unset($data['roles']);
        if (empty($data['password'])) unset($data['password']);
        else $data['password']=Hash::make($data['password']);
        $data['is_verified']=$request->boolean('is_verified');
        $old = $user->toArray(); $user->update($data); $user->roles()->sync($request->input('roles',[]));
        AuditService::log('user.update','identity',$user,$old,$data);
        return redirect(route('admin.users.index'))->with('success','کاربر به‌روزرسانی شد.');
    }
    public function destroy(User $user) {
        if ((int)$user->id === (int)auth()->id()) return back()->withErrors(['user'=>'امکان حذف حساب کاربری فعلی وجود ندارد.']);
        if ($user->hasRole('super-admin')) return back()->withErrors(['user'=>'حذف مدیر کل مجاز نیست.']);
        AuditService::log('user.delete','identity',$user);
        $user->delete();
        return redirect(route('admin.users.index'))->with('success','کاربر حذف شد.');
    }
}
