<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ProfileController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $addresses = CustomerAddress::where('user_id',$user->id)->orderBy('is_default','desc')->get();
        return view('customer.profile', compact('user','addresses'));
    }
    public function update(Request $request) {
        $user = $request->user();
        $d=$request->validate(['name'=>'required|string|max:100','mobile'=>'nullable|string|max:20','national_code'=>'nullable|string|max:20']);
        $user->update($d);
        return back()->with('success','پروفایل به‌روزرسانی شد');
    }
    public function changePassword(Request $request) {
        $request->validate([
            'current_password'=>'required|string',
            'password'=>'required|string|min:8|confirmed|different:current_password',
        ]);
        $user=$request->user();
        if (!Hash::check($request->current_password,$user->password)) {
            return back()->withErrors(['current_password'=>'رمز فعلی اشتباه است']);
        }
        $user->update(['password'=>Hash::make($request->password)]);
        $request->session()->regenerate();
        return back()->with('success','رمز عبور تغییر کرد');
    }
    public function addressStore(Request $request) {
        $d=$request->validate(['title'=>'required|string','recipient_name'=>'required|string','phone'=>'required|string','postal_code'=>'required|string','address'=>'required|string','city'=>'required|string','province'=>'required|string','is_default'=>'boolean']);
        $address=CustomerAddress::create(array_merge($d,['user_id'=>$request->user()->id]));
        if ($request->boolean('is_default')) $address->setDefault();
        return back()->with('success','آدرس ثبت شد');
    }
    public function addressDestroy(Request $request, CustomerAddress $address) {
        abort_unless($address->user_id === $request->user()->id, 404);
        $address->delete();
        return back()->with('success','آدرس حذف شد');
    }
}
