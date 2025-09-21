<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Education;

class EducationController extends Controller
{
    public function setEducation($storeID)
    {
        session(['storeID' => $storeID]);

        return redirect()->route('educations.index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $educations = Education::all();
        return view('educations.index', compact('educations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $storeID = session('storeID');

        // if (!$storeID) {
        //     return redirect('/login');
        // }

        // return view('educations.create', compact('storeID'));
        return view('educations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'degree_name' => 'required',
            'year_start' => 'required',
            'year_end' => '',
            'institution' => 'required',
            'description' => 'required'
        ]);

        Education::create($request->all());
        return redirect()->route('educations.index')->with('success', 'Educations added successfully.');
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
    public function edit(Education $education)
    {
        $storeID = session('storeID');

        die($storeID);

        if (!$storeID) {
            return redirect('/login');
        }

        return view('educations.edit', compact('education', 'storeID'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $request->validate([
            'degree_name' => 'required',
            'year_start' => 'required',
            'year_end' => '',
            'institution' => 'required',
            'description' => 'required'
        ]);

        $education->update($request->all());
        return redirect()->route('educations.index')->with('success', 'Education updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('educations.index')->with('success', 'Education deleted successfully.');
    }
}
