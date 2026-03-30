<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <style>
    .imageThree{
        width: 350px;
        border-radius: 350px;
    }
  </style>
  <body>
    <div class="container my-5">
       <div class="row">
            <div class="col-6">
            <h1>Your Profile</h1>
            
            <div class="row my-5">
                <div class="col-6">
                    <p><strong>Name - </strong>{{$student->firstName." ".$student->lastName}}</p>
                    <p><strong>Email - </strong>{{$student->email}}</p>
                    <p><strong>Phone - </strong>{{$student->phone}}</p>
                    <p><strong>Gender - </strong>{{$student->gender == 'M' ? 'Male' : 'Female'}}</p>
                    <p><strong>Department - </strong>{{$student->department}}</p>
                    <p><strong>Status - </strong> <span class="badge bg-success">{{$student->status == 1 ? 'Active' : 'Not Active'}}</span></p>
                </div>
                <div class="col-6">
                    @forelse($student->books as $book)
                    <div class="bg-success text-white px-2 py-2 rounded mb-3">
                        <div class="d-flex">
                            <div>
                                <p><strong>Book Name - </strong>{{$book->book_name}}</p>
                                <p><strong>Book Type - </strong>{{$book->book_type}}</p>
                            </div>
                            <div class="ms-auto">
                                <a href="/delete-book/{{$book->id}}" class="btn btn-danger">x</a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p></p>
                    @endforelse
                </div>
            </div>
            
            <div class="my-4 d-flex gap-2">
                <a href="" class="btn btn-primary">Edit</a>
                <a href="/delete-profile/{{$student->id}}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete your profile')">Delete</a>
                <form action="/logout" method="post">
                    @csrf
                    <button type="submit" class="btn btn-warning text-white" onclick="return confirm('Are you sure you want to logout')">Logout</button>
                </form>
                <a href="add-book" class="btn btn-success">Add Book</a>
            </div>
            @if($student->isAdmin)
                <div class="d-grid">
                    <a href="view-student" class="btn btn-success fs-4 py-4 px-5">View Student</a>
                </div>
            @endif
            </div> 
            <div class="col-6 text-center">
                <h1>Welcome <br><span class="text-danger">{{$student->firstName." ".$student->lastName}}</span></h1>
                <img src="{{asset('storage/uploads/'.$student->image)}}" alt="" class="imageThree my-5">
            </div> 
       </div> 
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>