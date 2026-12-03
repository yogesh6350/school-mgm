<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::all();
        return view('school.admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('school.admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'title'       => 'required|string|max:255',
        'subtitle'    => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        'button_text' => 'nullable|string|max:100',
        'button_link' => 'nullable|string|max:255',
        'sort_order'  => 'nullable|integer|min:0',
        'status'      => 'required|boolean',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath =$request->file('image')->store('sliders', 'public');
    }

    $data = [
        'title'       => $request->title,
        'subtitle'    => $request->subtitle,
        'description' => $request->description,
        'image'       => $imagePath,
        'button_text' => $request->button_text,
        'button_link' => $request->button_link,
        'sort_order'  => $request->sort_order ?? 0,
        'status'      => $request->status,
    ];

    Slider::create($data);

    return redirect()->route('sliders.index')->with('success', 'Slider added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('school.admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $request->validate([
        'title'       => 'required|string|max:255',
        'subtitle'    => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'button_text' => 'nullable|string|max:100',
        'button_link' => 'nullable|string|max:255',
        'sort_order'  => 'nullable|integer|min:0',
        'status'      => 'required|boolean',
    ]);

    $imagePath = $slider->image;
    if ($request->hasFile('image')) {
        if ($slider->image && Storage::disk('public')->exists($slider->image)) {
            Storage::disk('public')->delete($slider->image);
        }
        $imagePath = $request->file('image')->store('sliders', 'public');
    }

    $data = [
        'title'       => $request->title,
        'subtitle'    => $request->subtitle,
        'description' => $request->description,
        'image'       => $imagePath,
        'button_text' => $request->button_text,
        'button_link' => $request->button_link,
        'sort_order'  => $request->sort_order ?? 0,
        'status'      => $request->status,
    ];

    $slider->update($data);

    return redirect()->route('sliders.index')->with('success', 'Slider updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        $slider->delete();

    return redirect()->route('sliders.index')->with('success', 'Slider deleted successfully.');
    }
}
