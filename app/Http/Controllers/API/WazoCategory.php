<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WazoCategory extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $categories = Category::get(); // Replace with actual logic to fetch categories

        return response()->json([
            'status' => 'success',
            'message' => 'Categories retrieved successfully',
            'count' => $categories->count(),
            'data' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validated->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validated->errors()], 422);
        }

        $data['name'] = $request->input('name');
        $data['slug'] = Str::slug($request->input('name'));
        $category = Category::create($data);

        return response()->json(['status' => 'success', 'category' => $category]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);
        if (! $category) {
            return response()->json(['status' => 'error', 'message' => 'Category not found'], 404);
        }

        return response()->json(['status' => 'success', 'category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validated->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validated->errors()], 422);
        }
        $category = Category::find($id);

        if ($category) {
            $data['name'] = $request->input('name');
            $data['slug'] = Str::slug($request->input('name'));
            $category->update($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Category updated successfully',
                'category' => $category]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Category not found'], 404);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->destroy($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Category deleted successfully']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Category not found'], 404);
        }
    }
}
