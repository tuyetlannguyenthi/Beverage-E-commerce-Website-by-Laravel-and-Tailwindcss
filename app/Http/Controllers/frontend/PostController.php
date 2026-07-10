<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $query = Post::where('status', 1);

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%$q%")
                  ->orWhere('description', 'like', "%$q%")
                  ->orWhere('content', 'like', "%$q%");
            });
        }

        $posts = $query->orderBy('created_at', 'DESC')
                    ->paginate(8)
                    ->appends($request->query());
                    
        return view('frontend.post', compact('posts', 'q'));
    }
    public function new()
    {
        
        return view('frontend.postnew');
    }

    public function detail($slug)
    {
        $post = Post::where('slug', $slug)
                    ->where('status', 1)
                    ->firstOrFail();
        
        $related_posts = Post::where('status', 1)
                            ->where('id', '!=', $post->id)
                            ->limit(3)
                            ->get();
                    
        return view('frontend.post-detail', compact('post', 'related_posts'));
    }
}
