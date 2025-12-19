<?php

namespace App\Http\Controllers;
use App\Product;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function index()
    {
        $resources = Product::all();
       
        return response()->json($resources);
    }

    public function show($id)
    {
        $resource = Product::findOrFail($id);
        return response()->json($resource);
    }

    public function store(Request $request)
    {
        $resource = Product::create($request->all());
        return response()->json($resource, 201);
    }

    public function update(Request $request, $id)
    {
        $resource = Product::findOrFail($id);
        $resource->update($request->all());
        return response()->json($resource);
    }

    public function destroy($id)
    {
        $resource = Product::findOrFail($id);
        $resource->delete();
        return response()->json(null, 204);
    }
}
