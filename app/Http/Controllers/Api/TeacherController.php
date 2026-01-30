<?php

namespace App\Http\Controllers\Api;

use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::get();

        return response()->json([
            "status" => true,
            "data"   => $teachers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:teachers,email',
            'subject'    => 'required|string|max:100',
            'experience' => 'required|integer|min:0|max:50'
        ]);

        $teacher = Teacher::create([
            "name"       => $request->name,
            "email"      => $request->email,
            "subject"    => $request->subject,
            "experience" => $request->experience
        ]);

        return response()->json([
            "status"  => true,
            "message" => "Teacher added successfully",
            "data"    => $teacher
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $teacher = Teacher::find($id);

        if(!$teacher){
            return response()->json([
                'status' => false,
                'message' => 'Teacher not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $teacher
        ]);
    }

    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, Teacher $teacher){

        $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:teachers,email,' .$teacher->id,
            'subject'    => 'required|string|max:100',
            'experience' => 'required|integer|min:0|max:50'
        ]);

        $teacher->update([
            'name'       => $request->name,
            'email'      => $request->email,
            'subject'    => $request->subject,
            'experience' => $request->experience
        ]);

        return response()->json([
            'status' => true,
            'message' => "Teacher Updated Successfully",
            'data'     => $teacher
        ], 200);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $teacher = Teacher::find($id);

        if(!$teacher){
           return response()->json([
                "status" => false,
                "message" => "Teacher not found"
           ], 404);
        }


        $teacher->delete();

        return response()->json([
            "status" => true,
            "message" => "Teacher deleted successfully!"
        ], 200);
    }
}
