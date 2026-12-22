<?php

namespace App\Http\Controllers;
use App\Models\footers;
use Illuminate\Http\Request;

class FootersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $footers = footers::all();
        return view('admin.footers.index', compact('footers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.footers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'key_name' => 'required|string|max:255|unique:footers,key_name',
            'value' => 'required|string|max:255',
        ]);

        footers::create([
            'key_name' => $request->key_name,
            'value' => $request->value,
        ]);

        return redirect()->route('admin.footers.index')->with('success', 'Footer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(footers $footer)
    {
        return view('admin.footers.show', compact('footer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(footers $footer)
    {
        return view('admin.footers.edit', compact('footer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, footers $footer)
    {
        $request->validate([
            'key_name' => 'required|string|max:255|unique:footers,key_name,' . $footer->id,
            'value' => 'required|string|max:255',
        ]);

        $footer->update([
            'key_name' => $request->key_name,
            'value' => $request->value,
        ]);

        return redirect()->route('admin.footers.index')->with('success', 'Footer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(footers $footer)
    {
        $footer->delete();
        return redirect()->route('admin.footers.index')->with('success', 'Footer deleted successfully.');
    }
}