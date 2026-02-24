<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CmsGenericController extends Controller
{
    protected $model;

    public function __construct($modelClass)
    {
        $this->model = new $modelClass;
    }

    public function index()
    {
        $query = $this->model->where('is_active', true);
        
        // Check which order column exists
        if (\Schema::hasColumn($this->model->getTable(), 'sort_order')) {
            $query->orderBy('sort_order');
        } elseif (\Schema::hasColumn($this->model->getTable(), 'order')) {
            $query->orderBy(\DB::raw('`order`'));
        }
        
        $items = $query->get();
        return response()->json($items);
    }

    public function all()
    {
        $query = $this->model->newQuery();
        
        // Check which order column exists
        if (\Schema::hasColumn($this->model->getTable(), 'sort_order')) {
            $query->orderBy('sort_order');
        } elseif (\Schema::hasColumn($this->model->getTable(), 'order')) {
            $query->orderBy(\DB::raw('`order`'));
        }
        
        $items = $query->get();
        return response()->json($items);
    }

    public function show($id)
    {
        $item = $this->model->findOrFail($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $item = $this->model->create($request->all());
        return response()->json($item, 201);
    }

    public function update(Request $request, $id)
    {
        $item = $this->model->findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = $this->model->findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Item deleted successfully']);
    }
}
