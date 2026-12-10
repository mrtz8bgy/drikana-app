<?php
namespace App\Http\Controllers\Admin\Marketplace;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class VendorController extends Controller {
    public function index() { $vendors=Vendor::where('provider_type','seller')->with('user','stores','wallet')->paginate(15); return view('admin.marketplace.vendors.index', compact('vendors')); }
    public function create() { return view('admin.marketplace.vendors.create',['users'=>$this->availableUsers()]); }
    public function store(Request $request) {
        $data=$request->validate($this->rules());
        $this->assertSellerAccount($data['user_id'] ?? null);
        $data['provider_type']='seller';
        DB::transaction(function () use ($data) {
            $vendor=Vendor::create($data);
            $this->syncVendorRole($vendor, null);
        });
        return redirect()->route('marketplace.vendors.index')->with('success','فروشنده ثبت شد.');
    }
    public function edit(Vendor $vendor) { abort_unless($vendor->provider_type==='seller',403); return view('admin.marketplace.vendors.edit',['vendor'=>$vendor,'users'=>$this->availableUsers($vendor)]); }
    public function update(Request $request, Vendor $vendor) {
        abort_unless($vendor->provider_type==='seller',403);
        $data=$request->validate($this->rules($vendor));
        $this->assertSellerAccount($data['user_id'] ?? null);
        if ((int) ($data['user_id'] ?? 0)!==(int) ($vendor->user_id ?? 0)
            && ($vendor->stores()->exists()
                || $vendor->walletTransactions()->exists()
                || $vendor->withdrawals()->exists()
                || $vendor->commissions()->exists())) {
            throw ValidationException::withMessages([
                'user_id'=>'حساب فروشنده به‌دلیل داشتن فروشگاه یا سابقهٔ مالی قابل تغییر نیست.',
            ]);
        }
        DB::transaction(function () use ($vendor, $data) {
            $previousUserId=$vendor->user_id;
            $vendor->update($data);
            $this->syncVendorRole($vendor, $previousUserId);
        });
        return redirect()->route('marketplace.vendors.index')->with('success','فروشنده به‌روزرسانی شد.');
    }
    public function destroy(Vendor $vendor) {
        abort_unless($vendor->provider_type==='seller',403);
        if ($vendor->wallet()->exists() || $vendor->stores()->exists()) {
            return back()->withErrors(['vendor'=>'فروشنده دارای فروشگاه یا سابقهٔ مالی است و قابل حذف نیست؛ برای توقف فعالیت، وضعیت او را معلق کنید.']);
        }

        DB::transaction(function () use ($vendor) {
            $userId=$vendor->user_id;
            $vendor->delete();
            $this->syncVendorRole(null, $userId);
        });
        return redirect()->route('marketplace.vendors.index')->with('success','فروشنده حذف شد.');
    }

    private function rules(?Vendor $vendor = null): array
    {
        $userRule=Rule::unique('vendors','user_id');
        if ($vendor) $userRule->ignore($vendor->id);

        return [
            'name'=>'required|string|max:255',
            'national_id'=>'nullable|string|max:20',
            'status'=>'required|in:pending,active,suspended',
            'user_id'=>['nullable','exists:users,id',$userRule],
        ];
    }

    private function syncVendorRole(?Vendor $vendor, ?int $previousUserId): void
    {
        $role=Role::firstOrCreate(
            ['slug'=>'vendor'],
            ['name'=>'فروشنده','description'=>'مدیریت فروش و کیف پول فروشنده','is_system'=>true]
        );

        if ($previousUserId && (!$vendor || $previousUserId !== (int) $vendor->user_id)
            && !Vendor::where('user_id',$previousUserId)->exists()) {
            $previousUser=User::find($previousUserId);
            $previousUser?->roles()->detach($role->id);
            if ($previousUser?->user_type==='vendor') {
                $previousUser->update(['user_type'=>'customer']);
            }
        }

        if ($vendor?->user_id) {
            $user=User::findOrFail($vendor->user_id);
            $providerRoles=Role::whereIn('slug',['vendor','maker','repairer'])->pluck('id')->all();
            $user->roles()->detach($providerRoles);
            $user->roles()->syncWithoutDetaching([$role->id]);
            $user->update(['user_type'=>'vendor']);
        }
    }

    private function assertSellerAccount(?int $userId): void
    {
        if (!$userId) {
            return;
        }

        $user=User::with('roles')->findOrFail($userId);
        if (in_array($user->user_type,['admin','store-manager','maker','repairer'],true)
            || $user->roles->contains(fn ($role) => in_array($role->slug,['maker','repairer'],true))) {
            throw ValidationException::withMessages([
                'user_id'=>'این حساب به نقش دیگری تعلق دارد؛ فروشنده باید حساب مستقل داشته باشد.',
            ]);
        }
    }

    private function availableUsers(?Vendor $vendor = null)
    {
        $linkedUsers=Vendor::whereNotNull('user_id')
            ->when($vendor,fn($query)=>$query->where('id','!=',$vendor->id))
            ->select('user_id');

        return User::where(function ($query) use ($vendor): void {
            $query->whereIn('user_type',['customer','vendor']);
            if ($vendor?->user_id) {
                $query->orWhere('id',$vendor->user_id);
            }
        })->whereNotIn('id',$linkedUsers)->orderBy('name')->get();
    }
}
