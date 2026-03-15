<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Post';
        $list = Post::select('topic_id', 'title', 'slug', 'content', 'description', 'thumbnail', 'type', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.post.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Post';
        $list = Post::select('topic_id', 'title', 'slug', 'content', 'description', 'thumbnail', 'type', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.post.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $topics = Topic::all();
        return view('backend.post.create', compact('topics'));
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = new Post();

        $slug = Str::slug($request->slug);
        $post->title = $request->title;
        $post->slug = $slug;
        $post->description = $request->description;
        $post->content = $request->content;
        $post->type = $request->type;
        $post->status = $request->status;
        $post->topic_id = $request->topic_id;
        $post->created_by = Auth::id() ?? 1;
        $post->created_at = now();
        $post->updated_at = now();

        // Xử lý upload ảnh thumbnail
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '_' . time() . '.' . $extension;
            $file->move(public_path('images/posts'), $imageName);
            $post->thumbnail = $imageName;
        }

        $post->save();

        return redirect()->route('post.index')->with('success', 'Thêm bài viết thành công');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        return view('backend.post.show', compact('post'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::find($id);
        $topics = Topic::all();
        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Post::select('id')->get();
        return view('backend.post.edit', compact('list', 'post', 'topics'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::find($id);
        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $slug = Str::slug($request->slug);
        $post->title = $request->title;
        $post->slug = $slug;
        $post->description = $request->description;
        $post->content = $request->content;
        $post->type = $request->type;
        $post->status = $request->status;
        $post->topic_id = $request->topic_id;
        $post->created_by = Auth::id() ?? 1;
        $post->created_at = now();
        $post->updated_at = now();

        // Xử lý upload ảnh thumbnail
        if ($request->hasFile('thumbnail')) {
            // XÓA ẢNH CŨ nếu tồn tại
            if ($post->image) {
                $oldImagePath = public_path('images/posts/' . $post->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            // UPLOAD ẢNH MỚI
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '_' . time() . '.' . $extension;
            $file->move(public_path('images/posts'), $imageName);
            $post->thumbnail = $imageName;
        }

        $post->save();

        return redirect()->route('post.index')->with('success', 'Thêm bài viết thành công');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::onlyTrashed()->find($id);
        if ($post == null) {
            return redirect()->route('post.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        // Xóa ảnh nếu tồn tại
        $imagePath = public_path('images/post/' . $post->image);
        if (file_exists($imagePath)) {
            unlink($imagePath); // Xóa ảnh vật lý trên ổ đĩa
        }

        $post->forceDelete();
        return redirect()->route('post.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $post = Post::find($id);
        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $post->created_by = Auth::id() ?? 1;
        $post->created_at = now();
        $post->status = ($post->status == 1) ? 0 : 1;
        $post->save();

        return redirect()->route('post.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $post = Post::find($id);
        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $post->delete();
        return redirect()->route('post.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $post = Post::onlyTrashed()->find($id);
        if ($post == null) {
            return redirect()->route('post.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $post->restore();
        return redirect()->route('post.trash')->with('success', 'Khôi phục thành công');
    }
}
