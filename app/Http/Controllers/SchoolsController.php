<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

class SchoolsController extends Controller
{
    public function index() {
        $schools = School::all();
        return view('schools.index', compact('schools'));
        echo 'aqui debe de ir el listado de escuelas';
    }

    public function create() {
        return view('schools.create');   
    }

    public function store(Request $request){
        School::create([
            'name'=>$request->name,
            'street_name'=>$request->street_name,
            'street_number'=>$request->street_number,
            'city'=>$request->city,
            'state'=>$request->state,
            'zip'=>$request->zip,
            'country'=>$request->country
        ]);
        return redirect('http://localhost:8000/schools');
    }

    public function edit($id){
        $school = School::findOrFail($id);
        return view('schools.edit', compact('school'));
    }

    public function update(Request $request, $id){
        $school = School::findOrFail($id);

        $school->update([
            'name'=>$request->name,
            'street_name'=>$request->street_name,
            'street_number'=>$request->street_number,
            'city'=>$request->city,
            'state'=>$request->state,
            'zip'=>$request->zip,
            'country'=>$request->country
        ]);

        return redirect('/schools');
    }

    public function destroy($id){
        $school = School::findOrFail($id);
        $school->delete();
        return redirect('/schools');
    }
}
