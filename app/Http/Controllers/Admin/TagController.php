<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tags = Tag::latest()->paginate(5);
        return view('admin.tags.index')->with('tags', $tags);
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
    public function store(Request $request)
    {
        //Validate incomming request
        $validatedData = $request->validate([
            'name'=>'required|string|max:255'
        ]);

        //insert validated data into database
        Tag::create([
            ...$validatedData,
            'slug' => Str::slug($validatedData['name'])
        ]);
        return back()->with('success', 'Tag Created!');
        // return to a view once the data has been stored
        //  return redirect()->route('admin.tags.index')->with('success', 'Tag successfyll created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        //
        $validatedData = request()->validate([
            'name'=>'required|string|max:255',
            'slug'=>'required|string|unique:tags,slug,'.$tag->id
        ]);

        $tag->update($validatedData);
        return back()->with('success', 'Tag updated seccessfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        //
        Tag::destroy($tag->id);
        return back()->with('success', 'Tag Deleted!');

    }
    public function bulkDelete(Request $request)
    {
        $ids = json_decode($request->input('ids'),true);
        if (is_array($ids) && count($ids) > 0) {
            Tag::whereIn('id', $ids)->delete();
            return back()->with('success', 'Categories Deleted!.');
        }
            return back()->with('error', 'Categories Not found!.');
    }
}
