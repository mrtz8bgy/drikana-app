<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function login(Request $request) {
        $request->validate(['email'=>'required|email','password'=>'required|string']);
        if (Auth::attempt($request->only('email','password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            AuditService::log('login','identity');
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors(['email'=>'ایمیل یا رمز عبور نادرست است.'])->withInput();
    }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request) {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'mobile'=>'nullable|string|max:20|unique:users,mobile',
            'password'=>'required|string|min:8|confirmed',
        ]);
        $user = User::create([...$data,'password'=>Hash::make($data['password']),'user_type'=>'customer','status'=>'active']);
        $user->roles()->attach(\App\Models\Role::where('slug','customer')->first()?->id);
        Auth::login($user);
        AuditService::log('register','identity',$user);
        return redirect(route('dashboard'));
    }
    public function logout(Request $request) {
        AuditService::log('logout','identity');
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect(route('home'));
    }
}
