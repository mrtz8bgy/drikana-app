<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages=ContactMessage::latest()->paginate(20);
        return view('admin.contact-messages.index',compact('messages'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        $request->validate(['status'=>'required|in:new,read,replied,closed']);
        $message->update(['status'=>$request->status]);
        return back()->with('success','وضعیت پیام به‌روزرسانی شد.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success','پیام حذف شد.');
    }
}
