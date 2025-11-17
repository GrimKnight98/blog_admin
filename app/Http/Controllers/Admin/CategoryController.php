<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        //
        $categories = Category::latest()->paginate(5);
        return view('admin.categories.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validate incomming request
        $validatedData = $request->validate([
            'name'=>'required|string|max:255'
        ]);

        //insert validated data into database
        Category::create([
            ...$validatedData,
            'slug' => Str::slug($validatedData['name'])
        ]);
        // return to a view once the data has been stored
         return redirect()->route('admin.categories.index')->with('success', 'Categoría creada correctamente.');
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
        $validatedData = request()->validate([
            'name'=>'required|string|max:255',
            'slug'=>'required|string|unique:categories,slug,'.$category->id,
        ]);
        $category->update($validatedData);

        return back()->with('success', 'Category Updated!');
        // return view('admin.categories.index')->with('success', 'Category Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
        Category::destroy($category->id);
        return back()->with('success', 'Category Deleted!');
    }
    public function bulkDelete(Request $request)
    {
        $ids = json_decode($request->input('ids'),true);
        if (is_array($ids) && count($ids) > 0) {
            Category::whereIn('id', $ids)->delete();
            return back()->with('success', 'Categories Deleted!.');
        }
            return back()->with('error', 'Categories Not found!.');
    }
}
