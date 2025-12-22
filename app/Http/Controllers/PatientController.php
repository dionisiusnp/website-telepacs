<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientController extends Controller
{

public function store(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'date_of_birth' => 'required|date',
        'gender' => 'required|string',
    ]);

    Patient::create($validatedData);
    return redirect()->route('patients.index')->with('success', 'Patient added successfully.');
}

}
