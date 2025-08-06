<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message; // ✅ Correct import for the Message model
 use App\Events\MessageSent;
 use App\Events\MessageUpdated;
use App\Events\MessageDeleted;
use App\Events\MessageRead;
class MessageController extends Controller
{
   

// Update Message
public function update(Request $request, $id)
{
    $request->validate([
        'message' => 'required|string|max:1000',
    ]);

    $message = Message::findOrFail($id);
    $message->message = $request->message;
    $message->save();

    return redirect()->back()->with('success', 'Message updated');
}

public function destroy($id)
{
    $message = Message::findOrFail($id);
    $message->delete();

    return redirect()->back()->with('success', 'Message deleted');
}



// Example: MessageController.php ya koi receive logic




public function markAsRead(Request $request)
{
    $message = Message::where('id', $request->message_id)
                ->where('to_id', auth()->id())
                ->first();

    if ($message) {
        $message->is_read = true;
        $message->save();

        // Fire event to notify the sender
        event(new MessageRead($message->id, $message->to_id, $message->from_id));
    }

    return response()->json(['status' => 'read']);
}


}
