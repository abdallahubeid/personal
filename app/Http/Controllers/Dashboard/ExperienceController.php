<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $experiences = Experience::latest()->paginate(config('app.page_size'));

        return view('dashboard.experiences.index', compact('experiences'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $experience = new Experience();

        return view('dashboard.experiences.create', compact('experience'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required',
            'field' => 'required',
            'company' => 'required',
            'description' => 'required',
        ]);


        $experience = Experience::create([

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'field' => $request->field,
            'company' => $request->company,
            'location' => $request->location,
            'description' => $request->description,

        ]);


        flash()->success('Experience added successfully');

        return redirect()->route('dashboard.experiences.index');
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
    public function edit(Experience $experience)
    {
        return view('dashboard.experiences.edit', compact('experience'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Experience $experience)
    {
        $request->validate([
            'start_date' => 'required',
            'field' => 'required',
            'company' => 'required',
            'description' => 'required',
        ]);


        $experience->update([

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'field' => $request->field,
            'company' => $request->company,
            'location' => $request->location,
            'description' => $request->description,

        ]);


        flash()->info('Experience updated successfully');

        return redirect()->route('dashboard.experiences.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience)
    {
        $experience->delete();

        flash()->error('Experience deleted successfully');

        return redirect()->route('dashboard.experiences.index');
    }
}
