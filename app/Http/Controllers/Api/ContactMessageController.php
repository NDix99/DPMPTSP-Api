<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $message = CmsContactMessage::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'data' => $message
        ], 201);
    }

    public function index(Request $request)
    {
        $query = CmsContactMessage::query()->orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $messages = $query->paginate($request->get('per_page', 15));

        return response()->json($messages);
    }

    public function show($id)
    {
        $message = CmsContactMessage::findOrFail($id);
        
        // Mark as read
        if ($message->status === 'pending') {
            $message->update(['status' => 'read']);
        }

        return response()->json($message);
    }

    public function reply(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'reply' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $message = CmsContactMessage::findOrFail($id);
        $message->update([
            'reply' => $request->reply,
            'status' => 'replied',
            'replied_at' => now(),
            'replied_by' => auth()->user()->name ?? 'Admin'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Balasan berhasil dikirim',
            'data' => $message
        ]);
    }

    public function destroy($id)
    {
        $message = CmsContactMessage::findOrFail($id);
        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dihapus'
        ]);
    }

    public function stats()
    {
        $stats = [
            'total' => CmsContactMessage::count(),
            'pending' => CmsContactMessage::where('status', 'pending')->count(),
            'read' => CmsContactMessage::where('status', 'read')->count(),
            'replied' => CmsContactMessage::where('status', 'replied')->count(),
        ];

        return response()->json($stats);
    }
}
