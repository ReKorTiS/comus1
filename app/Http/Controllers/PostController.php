<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::paginate(12);
        $categories = Category::all();
        return view('home',compact('posts','categories'));
    }


    public function store(StorePostRequest $request)
    {
        $name = $request->name;
        $count = Post::where('slug','like', $name.'%')->count();
        $slug = Str::slug($request->name).$count;

        $post = Post::query()->create([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $slug,
            'content' => $request->content,
            'user_id' => auth()->id(),
            'category_id' => $request->category_id
        ]);

        if ($post) {
            session()->flash('ok','Category created');
        }else{
            session()->flash('error','Что-то пошло не так');
        }

        return to_route('home');
    }
    public function destroy(Request $request)
    {
        $request->validate([
            'post' => 'required|exists:posts,id'
        ]);
        $post = Post::find($request->post);
        if ($post->delete()){
            session()->flash('ok','Post delete');
        }else{
            session()->flash('error','Что-то пошло не так');
        }
        return to_route('home');
    }
}