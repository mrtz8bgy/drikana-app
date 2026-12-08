<?php
namespace App\Http\Controllers\Admin\Notifications;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
class NotificationController extends Controller {
    public function index(Request $request) {
        $notifications = Notification::with('user')->latest()->paginate(15);
        return view('admin.notifications.index', compact('notifications'));
    }
    public function store(Request $request) {
        $d=$request->validate(['user_id'=>'required|exists:users,id','title'=>'required|string','message'=>'required|string','type'=>'nullable|string','url'=>'nullable|string']);
        Notification::create(array_merge($d,['type'=>$d['type']??'info']));
        return back()->with('success','نوتیفیکیشن ارسال شد');
    }
}
