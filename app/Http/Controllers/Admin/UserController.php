<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use App\Models\ProductionOrder;
use App\Models\RepairOrder;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
class UserController extends Controller {
    private const PROVIDER_TYPES = ['vendor','maker','repairer'];

    public function index(Request $request) {
        $users = User::with('roles')->when($request->filled('q'),fn($q)=>$q->where('name','like','%'.$request->q.'%')->orWhere('email','like','%'.$request->q.'%'))->latest()->paginate(15)->withQueryString();
        return view('admin.users.index',['users'=>$users]);
    }
    public function edit(User $user) { return view('admin.users.edit',['user'=>$user,'roles'=>$this->assignableRoles()]); }
    public function create() { return view('admin.users.create',['roles'=>$this->assignableRoles()]); }
    public function store(Request $request) {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'mobile'=>'nullable|string|max:20|unique:users,mobile',
            'national_code'=>'nullable|string|max:20',
            'password'=>'required|string|min:8',
            'user_type'=>'required|in:admin,store-manager,customer,vendor,maker,repairer',
            'status'=>'required|in:active,suspended',
            'roles'=>'nullable|array',
            'roles.*'=>'integer|exists:roles,id',
        ]);
        $data['password']=Hash::make($data['password']);
        $data['is_verified']=$request->boolean('is_verified');
        $roles=$data['roles']??[];
        unset($data['roles']);
        $user=DB::transaction(function () use ($data,$roles) {
            $user=User::create($data);
            $this->syncAccountType($user,$data['user_type'],$roles);
            return $user;
        });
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
            'user_type'=>'required|in:admin,store-manager,customer,vendor,maker,repairer',
            'status'=>'required|in:active,suspended',
            'roles'=>'nullable|array',
            'roles.*'=>'integer|exists:roles,id',
        ]);
        $roles=$data['roles']??[];
        unset($data['roles']);
        if (empty($data['password'])) unset($data['password']);
        else $data['password']=Hash::make($data['password']);
        $data['is_verified']=$request->boolean('is_verified');
        $old = $user->toArray();
        DB::transaction(function () use ($user,$data,$roles) {
            $user->update($data);
            $this->syncAccountType($user,$data['user_type'],$roles);
        });
        AuditService::log('user.update','identity',$user,$old,$data);
        return redirect(route('admin.users.index'))->with('success','کاربر به‌روزرسانی شد.');
    }
    public function destroy(User $user) {
        if ((int)$user->id === (int)auth()->id()) return back()->withErrors(['user'=>'امکان حذف حساب کاربری فعلی وجود ندارد.']);
        if ($user->hasRole('super-admin')) return back()->withErrors(['user'=>'حذف مدیر کل مجاز نیست.']);
        if (Vendor::where('user_id',$user->id)->exists()) return back()->withErrors(['user'=>'حساب دارای پروفایل مالی است و حذف نمی‌شود؛ برای توقف دسترسی، وضعیت آن را معلق کنید.']);
        AuditService::log('user.delete','identity',$user);
        $user->delete();
        return redirect(route('admin.users.index'))->with('success','کاربر حذف شد.');
    }

    private function assignableRoles()
    {
        return Role::whereNotIn('slug',self::PROVIDER_TYPES)->get();
    }

    private function syncAccountType(User $user, string $userType, array $roleIds): void
    {
        $providerType=$userType==='vendor'?'seller':$userType;
        $provider=Vendor::where('user_id',$user->id)->first();
        if ($provider && !in_array($userType,self::PROVIDER_TYPES,true)) {
            throw ValidationException::withMessages([
                'user_type'=>'برای حفظ سوابق کیف پول، این حساب باید یکی از نقش‌های فروشنده، سازنده یا تعمیرکار را داشته باشد.',
            ]);
        }

        if ($provider && $provider->provider_type!==$providerType
            && ($provider->stores()->exists()
                || $provider->walletTransactions()->exists()
                || $provider->withdrawals()->exists()
                || $provider->commissions()->exists()
                || ProductionOrder::where('assigned_user_id',$user->id)->exists()
                || RepairOrder::where('assigned_user_id',$user->id)->exists())) {
            throw ValidationException::withMessages([
                'user_type'=>'نقش این حساب به‌دلیل داشتن فروشگاه یا سابقهٔ مالی قابل تغییر نیست.',
            ]);
        }

        $providerRoleIds=Role::whereIn('slug',self::PROVIDER_TYPES)->pluck('id')->all();
        $roleIds=array_values(array_diff($roleIds,$providerRoleIds));
        if (in_array($userType,self::PROVIDER_TYPES,true)) {
            $providerRole=Role::firstOrCreate(
                ['slug'=>$userType],
                ['name'=>['vendor'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][$userType],'is_system'=>true]
            );
            $roleIds[]=$providerRole->id;
        }
        $user->roles()->sync(array_values(array_unique($roleIds)));

        if (in_array($userType,self::PROVIDER_TYPES,true)) {
            $provider=$provider ?: new Vendor();
            $provider->user_id=$user->id;
            $provider->name=$provider->name ?: $user->name;
            $provider->national_id=$provider->national_id ?: $user->national_code;
            $provider->provider_type=$providerType;
            $provider->status=$provider->status ?: 'active';
            $provider->save();
        }
    }
}
