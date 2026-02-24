<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsHero;
use Illuminate\Http\Request;

class CmsHeroController extends Controller
{
    public function index()
    {
        $heroes = CmsHero::where('is_active', true)
            ->orderBy(\DB::raw('`order`'))
            ->get();
        
        return response()->json($heroes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'cta_link' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);
        
        $hero = CmsHero::create($validated);
        
        return response()->json($hero, 201);
    }

    public function update(Request $request, $id)
    {
        $hero = CmsHero::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'cta_link' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);
        
        $hero->update($validated);
        
        return response()->json($hero);
    }

    public function destroy($id)
    {
        $hero = CmsHero::findOrFail($id);
        $hero->delete();
        
        return response()->json(['message' => 'Hero deleted successfully']);
    }
}
