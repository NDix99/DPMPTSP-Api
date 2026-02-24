<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use Illuminate\Http\Request;

class DinasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dinas = Dinas::withCount(['users', 'permitTemplates'])->get();
        
        return response()->json([
            'data' => $dinas
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Dinas $dinas)
    {
        $dinas->loadCount(['users', 'permitTemplates']);
        
        return response()->json([
            'data' => $dinas
        ]);
    }
}
