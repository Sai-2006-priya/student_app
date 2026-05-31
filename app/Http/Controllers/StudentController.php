<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    function create()
{
    return view('student.create');
}
function save(Request $request)
{
    $student = $request->id
        ? Student::find($request->id)
        : new Student();

    if (!$student) {
        return redirect('/student/view')->with('error', 'Record not found');
    }

    $student->fill($request->all());
    $student->save();

    return redirect('/student/view')
        ->with("success", "Student Saved Successfully!!");
}
        function get()
{
    if (!session()->has('user_id')) {
        return redirect('/login');
    }

    $datas = Student::all();

    return view('student.view', compact('datas'));
}
   function edit($id)
{
    $student = Student::find($id);

    return view('student.create', compact('student'));
}
    function delete(Request $request){
        $student=Student::find($request->id);
        $student->delete();
        return redirect('/student/view');
    }
    function lock(Request $request){
        $student=Student::find($request->id);
        if($student->is_active==1){
            $student->is_active=0;
        }else{
            $student->is_active=1;
        }
        $student->save();
        return redirect('/student/view');
    }

}
