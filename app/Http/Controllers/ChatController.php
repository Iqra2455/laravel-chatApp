<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function dashboard()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('chat.dashboard', compact('users'));
    }
public function chat($id)
{
    $user = User::findOrFail($id);


    // ✅ Mark messages as read from this user
    Message::where('from_id', $id)
        ->where('to_id', auth()->id())
        ->where('is_read', false)
        ->update(['is_read' => true]);


   $messages = Message::where(function ($query) use ($id) {
    $query->where(function ($q) use ($id) {
        $q->where('from_id', auth()->id())->where('to_id', $id);
    })->orWhere(function ($q) use ($id) {
        $q->where('from_id', $id)->where('to_id', auth()->id());
    });
})->orderBy('created_at')->get();


    // ✅ Sidebar user list with unread count
   $users = User::where('id', '!=', auth()->id())->get()->map(function ($user) {
    $user->unread = Message::where('from_id', $user->id)
        ->where('to_id', auth()->id())
        ->where('is_read', false)
        ->count();
    return $user;
});


    if (request()->ajax()) {
        return view('chat.ajax-chat-window', compact('user', 'messages'))->render(); // ✅ Sirf chat window return
    }

    return view('chat.chat', compact('user', 'messages', 'users')); // ✅ Full load ke liye
}




public function sendMessage(Request $request)
{
    $from_id = auth()->id();                // Sender ID
    $to_id = $request->input('to_id');      // Receiver ID

    $message = Message::create([
        'from_id' => $from_id,
        'to_id' => $to_id,
        'message' => $request->input('message'),
    ]);

broadcast(new MessageSent($message, $from_id, $to_id));


    return response()->json(['status' => 'Message Sent!', 'message' => $message]);
}
}