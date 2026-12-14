<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WazoPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $posts = Post::with('seo')->get();

        return response()->json(['status' => 'success',
            'message' => 'Posts retrieved successfully',
            'count' => $posts->count(),
            'posts' => $posts], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'category_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|max:2048',
        ]);
        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()], 422);
        }

        $logInUser = Auth::user();

        if ($logInUser->id !== $request->input('user_id')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $category = Category::find($request->category_id);
        if (! $category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $imagePath = null;
        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $file = $request->file('thumbnail');
            $filename = time().'_'.$file->getClientOriginalName();
            //  move file into Storage
            $file->move(public_path('storage/posts'), $filename);
            //   move to the database storage
            $imagePath = 'storage/posts/'.$filename;
        }
        $data['title'] = $request->input('title');
        $data['slug'] = Str::slug($request->input('title'));
        $data['content'] = $request->input('content');
        $data['excerpt'] = $request->input('excerpt') ?? null;
        $data['thumbnail'] = $imagePath ?? null;
        $data['user_id'] = $request->input('user_id');
        $data['category_id'] = $request->input('category_id');
        if (Auth::user()?->hasRole('admin')) {
            $data['status'] = 'published';
        }
        if (Auth::user()?->hasRole('editor', 'admin')) {
            $data['published_at'] = now();
        }
        // Save the post to the database
        $post = new Post($data);
        $post->save();

        return response()->json(['status' => 'success', 'message' => 'Post created successfully', 'post' => $post], 201);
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
        $post = Post::find($id);

        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $user = Auth::user();

        if ($user->id !== $post->user_id && ! $user->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'sometimes|integer|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'excerpt' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|max:2048',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string',
            'meta_keywords' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->safe()->except('thumbnail');

        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $file = $request->file('thumbnail');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('storage/posts'), $filename);
            $data['thumbnail'] = 'storage/posts/'.$filename;
        }

        $post->update($data);

        $seoData = Seo::where('post_id', $post->id)->first();
        $seoData->meta_title = $request->meta_title;
        $seoData->meta_description = $request->meta_description;
        $seoData->meta_keywords = $request->meta_keywords;
        $seoData->save();

        return response()->json(['status' => 'success', 'message' => 'Post updated successfully', 'post' => $post], 200);
    }

    /**
     * Update the thumbnail image of a blog post.
     */
    public function blogPostImage(Request $request, Post $post)
    {
        $user = Auth::user();

        if ($user->id !== $post->user_id && ! $user->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'thumbnail' => 'required|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = $request->file('thumbnail');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('storage/posts'), $filename);

        if ($post->thumbnail && file_exists(public_path($post->thumbnail))) {
            unlink(public_path($post->thumbnail));
        }

        $post->update(['thumbnail' => 'storage/posts/'.$filename]);

        return response()->json(['status' => 'success', 'message' => 'Post image updated successfully', 'post' => $post], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $post = Post::find($id);
        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        if (Auth::check() && (Auth::user()->id === $post->user_id || Auth::user()->hasRole('admin'))) {
            $post->delete();
        } else {
            return response()->json(['message' => 'Unauthorized to delete'], 403);
        }

        return response()->json(['status' => 'success', 'message' => 'Post deleted successfully'], 200);

    }
}
