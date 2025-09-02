<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;

class PostController extends Controller
{


    //بيجيب كل البوستات من database
public function index()
{
    $post = Post::with('user')->get();
    return response()->json([
        'status' => true,
        'data'   => PostResource::collection($post)
    ]);
}


    // بيستقبل البيانات من الفورم
public function store(StorePostRequest $request)
{
    if (!$request->user_id) {
        return response()->json([
            'status'  => false,
            'message' => 'user_id is required'
        ], 422);
    }

    $post = Post::create([
        "title"   => $request->title,
        "description"    => $request->description,
        "created_by" => $request->created_by,
        "user_id" => $request->user_id,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Post created successfully',
        'data'    => new PostResource($post)
    ], 201);
}


   //بيجيب بوست واحد عن طريق ال id 
public function show(string $id)
{
    $post = Post::with('user')->find($id);

    if (!$post) {
        return response()->json([
            'status'  => false,
            'message' => 'Post not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data'   => new PostResource($post)
    ]);
}


    //بيعدل بوست جديد
public function update(Request $request, string $id)
{
    $post = Post::find($id);
    if (!$request->user_id) {
        return response()->json([
            'status'  => false,
            'message' => 'user_id is required'
        ], 422);
    }

    if (!$post) {
        return response()->json([
            'status'  => false,
            'message' => 'Post not found'
        ], 404);
    }

    $post->update([
        "title"   => $request->title,
        "description"    => $request->description,
        "user_id" => $request->user_id
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Post updated successfully',
        'data'    => new PostResource($post)
    ]);
}



  // بيحذف بوست بال id
public function destroy(string $id)
{
    $post = Post::find($id);

    if (!$post) {
        return response()->json([
            'status'  => false,
            'message' => 'Post not found'
        ], 404);
    }

    $post->delete();

    return response()->json([
        'status'  => true,
        'message' => 'Post deleted successfully'
    ]);
}

}
