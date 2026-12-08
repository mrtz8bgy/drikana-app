<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
class NotificationController extends Controller {
    public function index(Request $request) {
        $notifications = Notification::where('user_id',$request->user()->id)->latest()->paginate(15);
        return view('customer.notifications', compact('notifications'));
    }
    public function markRead(Notification $notification) {
        if ($notification->user_id!==auth()->id()) abort(403);
        $notification->markAsRead();
        return back()->with('success','نشانه‌گذاری شد');
    }
    public function markAllRead(Request $request) {
        Notification::where('user_id',$request->user()->id)->where('is_read',false)->update(['is_read'=>true]);
        return back()->with('success','همه خوانده شدند');
    }
    public function unreadCount(Request $request) {
        return response()->json(['count'=>Notification::where('user_id',$request->user()->id)->where('is_read',false)->count()]);
    }
}
