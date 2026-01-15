<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\studReg;

class stdRegController extends Controller
{
       public function index()
    {
        return view('students');
    }

    public function fetch()
    {
        return response()->json(studReg::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:students',
            'name'       => 'required'
        ]);

        studReg::create($request->only('student_id','name','course','phone'));

        return response()->json(['status'=>true,'message'=>'Student added']);
    }
}


