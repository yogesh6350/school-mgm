<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::all();
        return view('school.admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('school.admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:pages,slug',
            'content'          => 'required',
            'placement'        => 'required|in:header,footer,both,standalone',
            'sort_order'       => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status'           => 'required|in:0,1,2',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pages', 'public');
        }

        $data = [
            'title'            => $request->title,
            'slug'             => $request->slug,
            'content'          => $request->content,
            'placement'        => $request->placement,
            'sort_order'       => $request->sort_order ?? 0,
            'image'            => $imagePath,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status'           => $request->status,
        ];

        Page::create($data);

        return redirect()->route('pages.index')->with('success', 'Page added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        return view('school.admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'content'          => 'required',
            'placement'        => 'required|in:header,footer,both,standalone',
            'sort_order'       => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status'           => 'required|in:0,1,2',
        ]);

        $imagePath = $page->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pages', 'public');
        }

        $page->update([
            'title'            => $request->title,
            'slug'             => $request->slug,
            'content'          => $request->content,
            'placement'        => $request->placement,
            'sort_order'       => $request->sort_order ?? 0,
            'image'            => $imagePath,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status'           => $request->status,
        ]);

        return redirect()->route('pages.index')->with('success', 'Record updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('pages.index')->with('success', 'Record deleted successfully.');
    }
}
