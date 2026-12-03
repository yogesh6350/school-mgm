<?php

namespace App\Http\Controllers;

use App\Models\Block;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blocks = Block::all();
        return view('school.admin.blocks.index', compact('blocks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return View('school.admin.blocks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'title'       => 'required|string|max:255',
        'identifier'  => 'required|string|max:255|unique:blocks,identifier',
        'subtitle'    => 'nullable|string|max:255',
        'content'     => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'button_text' => 'nullable|string|max:100',
        'button_link' => 'nullable|string|max:255',
        'position'    => 'required|in:home,about,sidebar,footer',
        'sort_order'  => 'nullable|integer|min:0',
        'status'      => 'required|boolean',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('blocks', 'public');
    }

    $data = [
        'title'       => $request->title,
        'identifier'  => $request->identifier,
        'subtitle'    => $request->subtitle,
        'content'     => $request->content,
        'image'       => $imagePath,
        'button_text' => $request->button_text,
        'button_link' => $request->button_link,
        'position'    => $request->position,
        'sort_order'  => $request->sort_order ?? 0,
        'status'      => $request->status,
    ];

    Block::create($data);

    return redirect()->route('blocks.index')->with('success', 'Block added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Block $block)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Block $block)
    {
        return view('school.admin.blocks.edit', compact('block'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Block $block)
    {
        $request->validate([
        'title'       => 'required|string|max:255',
        'identifier'  => 'required|string|max:255|unique:blocks,identifier,' . $block->id,
        'subtitle'    => 'nullable|string|max:255',
        'content'     => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'button_text' => 'nullable|string|max:100',
        'button_link' => 'nullable|string|max:255',
        'position'    => 'required|in:home,about,sidebar,footer',
        'sort_order'  => 'nullable|integer|min:0',
        'status'      => 'required|boolean',
    ]);

    $imagePath = $block->image;
    if ($request->hasFile('image')) {
        if ($block->image && Storage::disk('public')->exists($block->image)) {
            Storage::disk('public')->delete($block->image);
        }
        $imagePath = $request->file('image')->store('blocks', 'public');
    }

    $data = [
        'title'       => $request->title,
        'identifier'  => $request->identifier,
        'subtitle'    => $request->subtitle,
        'content'     => $request->content,
        'image'       => $imagePath,
        'button_text' => $request->button_text,
        'button_link' => $request->button_link,
        'position'    => $request->position,
        'sort_order'  => $request->sort_order ?? 0,
        'status'      => $request->status,
    ];

    $block->update($data);

    return redirect()->route('blocks.index')->with('success', 'Block updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Block $block)
    {
        $block->delete();

        return redirect()->route('blocks.index')->with('success', 'Record deleted successfully.');
    }
}
