<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function add_book(){
        return view('add-book');
    }

    public function create_book(Request $request){
        $book = new Book;
        $book-> stu_id = session('student-id');
        $book-> book_name = $request['book_name'];
        $book-> book_type = $request['book_type'];
        $book->save();

        return redirect('student-profile');
    }

    public function dlt_book($id){
        $book = Book::find($id)->delete();
        return back();
    }
}
