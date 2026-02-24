<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsUploadController extends Controller
{
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'folder' => 'nullable|string|in:news,gallery,heroes,services,facilities,organization,awards,achievements'
        ]);

        $folder = $request->input('folder', 'cms');
        $image = $request->file('image');
        
        // Generate unique filename
        $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
        
        // Store in public disk
        $path = $image->storeAs("cms/{$folder}", $filename, 'public');
        
        return response()->json([
            'success' => true,
            'path' => "/storage/{$path}",
            'url' => asset("storage/{$path}")
        ]);
    }

    public function deleteImage(Request $request)
    {
        $request->validate([
            'path' => 'required|string'
        ]);

        $path = str_replace('/storage/', '', $request->input('path'));
        
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Image not found'
        ], 404);
    }

    public function uploadMultiple(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'folder' => 'nullable|string'
        ]);

        $folder = $request->input('folder', 'cms');
        $uploadedFiles = [];

        foreach ($request->file('images') as $image) {
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs("cms/{$folder}", $filename, 'public');
            
            $uploadedFiles[] = [
                'path' => "/storage/{$path}",
                'url' => asset("storage/{$path}")
            ];
        }

        return response()->json([
            'success' => true,
            'files' => $uploadedFiles
        ]);
    }
}
