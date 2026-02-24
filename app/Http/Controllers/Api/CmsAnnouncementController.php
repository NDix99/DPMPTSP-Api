<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsAnnouncement;
use Illuminate\Http\Request;

class CmsAnnouncementController extends Controller
{
    public function active()
    {
        $announcements = CmsAnnouncement::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($announcements);
    }

    public function index()
    {
        $announcements = CmsAnnouncement::orderBy('created_at', 'desc')->get();
        
        return response()->json($announcements);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,danger,success',
            'priority' => 'integer|min:1|max:10',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean'
        ]);
        
        $announcement = CmsAnnouncement::create($validated);
        
        return response()->json($announcement, 201);
    }

    public function update(Request $request, $id)
    {
        $announcement = CmsAnnouncement::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'content' => 'string',
            'type' => 'in:info,warning,danger,success',
            'priority' => 'integer|min:1|max:10',
            'start_date' => 'date',
            'end_date' => 'date|after:start_date',
            'is_active' => 'boolean'
        ]);
        
        $announcement->update($validated);
        
        return response()->json($announcement);
    }

    public function destroy($id)
    {
        $announcement = CmsAnnouncement::findOrFail($id);
        $announcement->delete();
        
        return response()->json(['message' => 'Announcement deleted successfully']);
    }
}
