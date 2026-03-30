<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(){
        return view('register-student');
    }

    public function create_student(Request $request){
        $request->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $exists = Student::whereEmail($request->email)->exists();
        if($exists){
            return back()->with('error', 'Email Already Exits, Please use another Email');
        }

        if($request->hasFile('image')){
            $filename = time().'_'.$request->image->getClientOriginalName();
            $request->image->storeAs('uploads', $filename, 'public');
        }else{
            $filename = "default.png";
        }

        $student = new Student;

        $student->stu_id = mt_rand(1111, 9999);
        $student->firstName = $request['firstName'];
        $student->lastName = $request['lastName'];
        $student->email = $request['email'];
        $student->password = Hash::make($request['password']);
        $student->phone = $request['phone'];
        $student->gender = $request['gender'];
        $student->department = $request['department'];
        $student->image = $filename;
        $student->status = 1;
        $student->isAdmin = 0;

        $student->save();

        return redirect('view-student');
    }

    public function view_student(Request $request){
        $search = $request->search;
        if($search){
            $student = Student::where('email', 'like', "%$search%")->orWhere('firstName', 'like', "%$search%")->paginate(5)->withQueryString();
        }else{
            $student = Student::paginate(5);
        }

        return view('view-student', compact('student'));
    }

    public function edit_student($id){
        $student = Student::find($id);
        return view('edit-student', compact('student'));
    }

    public function update_student(Request $request, $id){
        $student = Student::find($id);

        if($request->hasFile('image')){
            $filename = time().'_'.$request->image->getClientOriginalName();
            $request->image->storeAs('uploads', $filename, 'public');
            $student->image = $filename;
        }

        $student->firstName = $request['firstName'];
        $student->lastName = $request['lastName'];
        $student->email = $request['email'];
        $student->phone = $request['phone'];

        $student->save();
        
        return redirect('view-student');
    }

    public function dlt_student($id){
        $student = Student::find($id)->delete();
        return back();
    }
}
