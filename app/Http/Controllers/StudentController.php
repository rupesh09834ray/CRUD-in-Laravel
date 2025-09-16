<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Student::all();
        return view('student.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([

            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'courses' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);
        $student = Student::create($validation);
        // dd($student);

        return redirect('/student/index')->with('status', 'created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validation = $request->validate([

            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'courses' => 'required|string|max:255',
            'country' => 'required|string|max:255'
        ]);

        $student->update($validation);

        return redirect()->route('student.index', $student->id)->with('status', 'edited successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('student.index')->with('status', 'student deleted');
    }

    // FOR SEARCHING THROUGH THE TABLE
    public function ind(Request $request)
    {
        $search = $request->input('search');

        $datas = Student::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                    ->orwhere('class', 'like', '%' . $search . '%')
                    ->orwhere('courses', 'like', '%' . $search . '%');
            })
            ->get();

        return view('student.index', compact('datas'));
    }
}
