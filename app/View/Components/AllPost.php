<?php

namespace App\View\Components;
use App\Models\Post;
use Illuminate\View\Component;

class AllPost extends Component
{
    public function render()
    {
        $q = trim((string) request('q', ''));
        $query = Post::where('status', 1);

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%$q%")
                  ->orWhere('description', 'like', "%$q%")
                  ->orWhere('content', 'like', "%$q%");
            });
        }

        $posts = $query->orderBy('created_at', 'DESC')
                    ->paginate(6)
                    ->appends(request()->query());
                    
        return view('components.all-post', compact('posts'));
    }
} 