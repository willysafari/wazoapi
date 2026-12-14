<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SeoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $seo = Seo::get();

        return response()->json([
            'status' => 'success',
            'message' => 'sucessfully data retrived',
            'data' => $seo,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = Validator::make($request->all(), [
            'post_id' => 'required|integer',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string',
            'meta_keywords' => 'required',
        ]);
        if ($validated->fails()) {
            return response()->json([
                'status' => 'failed',
                'error' => $validated->errors(),
            ]);
        }
        $dataid = Post::find($request->post_id);

        if (! $dataid) {
            return response()->json([
                'status' => 'failed',
                'message' => 'post not found',
            ]);

        } else {

            $data = Seo::create($validated->validated());

            return response()->json([
                'status' => 'sucess',
                'message' => 'Sucessfully Seo data created',
                'data' => $data,
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
