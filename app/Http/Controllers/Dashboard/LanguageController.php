<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $languages = Language::latest()->paginate(config('app.page_size'));

        return view('dashboard.languages.index', compact('languages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $language = new Language();

        return view('dashboard.languages.create', compact('language'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_language' => 'required',
        ]);


        $language = Language::create([

            'title_language' => $request->title_language,
        ]);


        flash()->success('Language added successfully');

        return redirect()->route('dashboard.languages.index');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Language $language)
    {
        return view('dashboard.languages.edit', compact('language'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Language $language)
    {
        $request->validate([
            'title_language' => 'required',
        ]);


        $language->update([

            'title_language' => $request->title_language,
        ]);


        flash()->info('Language updated successfully');

        return redirect()->route('dashboard.languages.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Language $language)
    {
        $language->delete();

        flash()->error('Languages deleted successfully');

        return redirect()->route('dashboard.languages.index');
    }
}
