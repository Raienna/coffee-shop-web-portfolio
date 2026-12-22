<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Requests\StoreFaQRequest;
use App\Http\Requests\UpdateFaQRequest;
use App\Models\FaQ;

class FaQController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all FAQs with latest first
        $faqs = FaQ::latest()->get();
        return view('admin.faqs.index', compact('faqs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //create new faq
        return view('admin.faqs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFaQRequest $request)
    {
        FaQ::create($request->validated());
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $faQ = FaQ::findOrFail($id);
        return view('admin.faqs.show', compact('faQ'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $faQ = FaQ::findOrFail($id);
        return view('admin.faqs.edit', compact('faQ'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFaQRequest $request, $id)
    {
        $faQ = FaQ::findOrFail($id);
        $faQ->update($request->validated());
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $faQ = FaQ::findOrFail($id);
        $faQ->delete();
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted successfully.');
    }

    public function PublicFAQs()
    {
        $faqs = FaQ::orderBy('category')->get();
        return view('faq-questions', compact('faqs'));
    }
}
