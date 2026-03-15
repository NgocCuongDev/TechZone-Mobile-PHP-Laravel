<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Post;

class PostNew extends Component
{
    public function render(): View|Closure|string
    {
        $post_list = Post::where('type', 'post')
            ->orderBy('created_at', 'DESC')
            ->limit(15)
            ->get();

        return view('components.post-new', compact('post_list'));
    }
}
