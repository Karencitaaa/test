<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentsController extends Controller
{
    public function list()
    {
        $name = "karen";
        $list = Student::all();
        return view('students.index')
            ->with('nombre', $name)
            ->with('lista', $list);
    }

    public function show($id)
    {
        $student = Student::find($id);

        return view('students.show', [
            'student' => $student,
            'key' => $id
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $student = new Student();
        $student->name = $request->name;
        $student->career = $request->career;
        $student->student_id = $request->student_id;
        $student->save();

        return redirect('/students/' . $student->id);
    }

    public function edit($id)
    {
        $student = Student::find($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        $student->name = $request->name;
        $student->career = $request->career;
        $student->student_id = $request->student_id;

        $student->save();

        return redirect('/students/' . $student->id);
    }
}
