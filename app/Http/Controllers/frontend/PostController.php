<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('type', 'post')->where('status', 1)->orderByDesc('created_at')->paginate(9);
        return view('frontend.post.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->where('status', 1)->firstOrFail();

        // Lấy các bài viết liên quan (cùng topic, khác id hiện tại)
        $relatedPosts = Post::where('topic_id', $post->topic_id)
            ->where('id', '!=', $post->id)
            ->where('status', 1)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('frontend.post.show', compact('post', 'relatedPosts'));
    }
}
