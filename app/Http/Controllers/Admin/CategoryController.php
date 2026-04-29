<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.dashboard', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $name = $request->name;
        $count = Category::where('slug','like', $name.'%')->count();
        $slug = Str::slug($request->name).$count;

        $category = Category::query()->create([
            'name' => $request->name,
            'slug' => $slug
        ]);

        if ($category) {
            session()->flash('ok','Category created');
        }else{
            session()->flash('error','Что-то пошло не так');
        }

        return to_route('admin.dashboard.categories');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'category' => 'required|exists:categories,id'
        ]);
        $category = Category::find($request->category);
        if ($category->delete()){
            session()->flash('ok','Category delete');
        }else{
            session()->flash('error','Что-то пошло не так');
        }
        return to_route('admin.dashboard.categories');

    }
}