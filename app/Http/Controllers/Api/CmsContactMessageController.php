<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsContactMessage;
use Illuminate\Http\Request;

class CmsContactMessageController extends Controller
{
    public function index()
    {
        $messages = CmsContactMessage::orderBy('created_at', 'desc')->paginate(20);
        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);
        
        $message = CmsContactMessage::create($validated);
        
        return response()->json([
            'message' => 'Message sent successfully',
            'data' => $message
        ], 201);
    }

    public function markAsRead($id)
    {
        $message = CmsContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        
        return response()->json($message);
    }

    public function reply(Request $request, $id)
    {
        $message = CmsContactMessage::findOrFail($id);
        
        $validated = $request->validate([
            'reply_message' => 'required|string'
        ]);
        
        $message->update([
            'reply_message' => $validated['reply_message'],
            'replied_at' => now(),
            'is_read' => true
        ]);
        
        return response()->json($message);
    }
}
