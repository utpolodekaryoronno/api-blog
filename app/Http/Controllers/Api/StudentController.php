<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentController extends Controller
{

    // index method
    public function index(){
        return response()->json([
            'status'  => true,
            'message' => "Student retrived successfully",
            'data'    => Student::get()
        ], 200);
    }



    // store method
    public function store(Request $request){
        $request->validate([
            'name'  => 'required|string|max:50',
            'email' => 'required|email|unique:students,email',
            'age'   => 'required|integer|min:1|max:100',
            'skill' => 'required|string|max:100'
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'skill' => $request->skill,
        ]);

        return response()->json([
            'status'  => true,
            'massege' => 'Student Added Successfully',
        ], 201);
    }


    // update method
    public function update(Request $request, $id){
        $student = Student::find($id);

        if(!$student){
            return response()->json([
                "status" => false,
                "message" => "Student not found",
            ], 404);
        }


        $request->validate([
            'name'  => 'required|string|max:50',
            'email' => 'required|email|unique:students,email,' . $id,
            'age'   => 'required|integer|min:1|max:100',
            'skill' => 'required|string|max:100'
        ]);


        $student->update([
            "name" => $request->name,
            "email" => $request->email,
            "age" => $request->age,
            "skill" => $request->skill
        ]);


        return response()->json([
            "status" => true,
            "message" => "Student Updated Successfully!",
            "data"     => $student
        ], 200);


    }


    // destroy method
    public function destroy($id){
        $student = Student::find($id);

        if(!$student){
            return response()->json([
                "status" =>false,
                "message" => "Student not found"
            ], 404);
        }

        $student->delete();

        return response()->json([
            "status" => true,
            "message" => "Student Delete Successfully!"
        ], 200);

    }


    // Search method
    public function search(Request $request){
        $students = Student::where('name', 'LIKE', '%'.$request->search.'%')
                            ->orWhere('email', 'LIKE', '%'.$request->search.'%')
                            ->orWhere('skill', 'LIKE', '%'.$request->search.'%')
                            ->get();


        return response()->json([
            "status"    => true,
            "data"      => $students,
        ], 200);
    }
}
