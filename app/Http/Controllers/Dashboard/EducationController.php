<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $educations = Education::latest()->paginate(config('app.page_size'));

        return view('dashboard.educations.index', compact('educations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $education = new Education();

        return view('dashboard.educations.create', compact('education'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required',
            'location' => 'required',
            'academic_degree' => 'required',
            'field' => 'required',
            'description' => 'required',
        ]);


        $experience = Education::create([

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'college' => $request->college,
            'location' => $request->location,
            'academic_degree' => $request->academic_degree,
            'field' => $request->field,
            'description' => $request->description,

        ]);


        flash()->success('Education added successfully');

        return redirect()->route('dashboard.educations.index');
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
    public function edit(Education $education)
    {
        return view('dashboard.educations.edit', compact('education'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $request->validate([
            'start_date' => 'required',
            'location' => 'required',
            'academic_degree' => 'required',
            'field' => 'required',
            'description' => 'required',
        ]);


        $education->update([

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'college' => $request->college,
            'location' => $request->location,
            'academic_degree' => $request->academic_degree,
            'field' => $request->field,
            'description' => $request->description,

        ]);


        flash()->info('Education updated successfully');

        return redirect()->route('dashboard.educations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();

        flash()->error('Education deleted successfully');

        return redirect()->route('dashboard.educations.index');
    }
}
