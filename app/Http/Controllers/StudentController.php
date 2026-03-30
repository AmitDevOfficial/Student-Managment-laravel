<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function login(){
        return view('login');
    }

    public function login_stu(Request $request){

        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $student = Student::whereEmail($request->email)->first();

        if(!$student){
            return back()->with('error', 'Invaild Email...');
        }
        if(!Hash::check($request->password, $student->password)){
            return back()->with('error', 'Invaild Cred...');
        }

        session([
            'student-id' => $student->stu_id,
            'admin' => $student->isAdmin
        ]);

        if($student->isAdmin){
            return redirect('view-student');
        }

        return redirect('student-profile');

    }

    public function student_profile(Request $request){
        $student = Student::with('books')->where('stu_id', session('student-id'))->first();
        return view('student-profile', compact('student'));
    }

    public function logout(){

        session()->flush();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('login');
    }
    
    public function dlt_profile($id){
        $student = Student::find($id)->delete();
        return redirect('/');
    }
}
