<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index()
    {
        // SQL: SELECT * FROM blogs;
        return response()->json([
            'status' => 'success',
            'data' => BlogResource::collection(Blog::all())
        ]);
    }
    public function store(BlogRequest $request)
    {
        // SQL: INSERT INTO blogs (user_id, title, content) VALUES (?, ?, ?);
        $blog = Blog::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json([
            'status' => 'success',
            'data' => new BlogResource($blog)
        ]);
    }
    public function update(BlogRequest $request, $id)
    {
        // SQL: SELECT * FROM blogs WHERE id = ? LIMIT 1;
        $blog = Blog::findOrFail($id);
        // SQL: UPDATE blogs SET title = ?, content = ? WHERE id = ?;
        $blog->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json([
            'status' => 'success',
            'data' => new BlogResource($blog)
        ]);
    }
    public function destroy($id)
    {
        // SQL: SELECT * FROM blogs WHERE id = ? LIMIT 1;
        $blog = Blog::findOrFail($id);
        // SQL: DELETE FROM blogs WHERE id = ?;
        $blog->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Blog deleted successfully'
        ]);
    }
    public function userBlogs($id)
    {
        // SQL: SELECT * FROM blogs;
        $blogs = Blog::all();

        $userBlogs = $blogs->where('user_id', $id)->values();

        return response()->json([
            'status' => 'success',
            'data' => BlogResource::collection($userBlogs)
        ]);
    }
}
