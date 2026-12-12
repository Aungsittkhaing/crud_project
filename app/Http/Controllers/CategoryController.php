<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class CategoryController extends Controller
{
    public function __construct()
    {
        View::share('fruit', 'apple');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        // $request->validate([
        //     'name' => 'required|string',
        //     'description' => 'required|string'
        // ]);
        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;
        $category->save();
        return redirect()->route('category.index')->with('create', 'category is successfully created');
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
        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        // $category->name = $request->name;
        // $category->description = $request->description;
        // $category->update();
        // return redirect()->route('category.index')->with('update', 'category is successfully updated');
        DB::table('categories')->where('id', $category->id)->update([
            'name' => $request->name,
            'description' => $request->description
        ]);
        return redirect()->route('category.index')->with('update', 'category is successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // $category->delete();
        // return redirect()->route('category.index')->with('delete', 'category is successfully deleted');
        DB::table('categories')->where('id', $category->id)->delete();
        return redirect()->route('category.index')->with('delete', 'category is successfully deleted');
    }
}
