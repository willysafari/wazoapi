<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class LikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function react(Request $request)
    {
        //
        $validated = Validator::make($request->all(), [
            'post_id' => 'required|integer|exists:posts,id',
            'status' => 'required|integer',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validated->errors(),
            ], 400);
        }
        $userId = Auth()->id();
        $postId = $request->post_id;
        $status = $request->status;

        $like = Like::where('user_id', $userId)->where('post_id', $postId)->first();
        // dd($like);
        if ($like) {
            if ($like->status == $status) {
                $like->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'success removed',

                ]);
            } else {
                $like->status = $status;
                $like->save();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Reaction Updated',

                ]);
            }
        } else {

            $likes = Like::create([
                'post_id' => $postId,
                'user_id' => $userId,
                'status' => $status,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Reaction added successfully',
                'data' => $likes,
            ]);
        }
        // $likes=Like::create($validated->validate());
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
    public function reaction(Request $request,Post $post)
    {
        // $validated = Validator::make($request->all(), [
        //     'post_id' => 'required|integer|exists:posts,id',
        // ]);

        // if ($validated->fails()) {
        //     return response()->json([
        //         'status' => 'failed',
        //         'message' => $validated->errors(),
        //     ], 400);
        // }

        // $postId = $request->post_id;
        $likes = Like::where('post_id', $post->id)->where('status', 1)->count();
        $dislikes = Like::where('post_id', $post->id)->where('status', 2)->count();

        return response()->json([
            'status' => 'success',
            'likes' => $likes,
            'dislike' => $dislikes,
            'posts' => $post->id,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
