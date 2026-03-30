<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <style>
    .imgOne{
      width: 40px;
      border-radius: 100px;
    }
  </style>
  <body>
    <div class="container my-5">
        <div class="row">
          <h1>View Student</h1>
          <div class="col">

              <div class="my-5 d-flex gap-2">
                <a href="student-profile" class="btn btn-primary me-auto">Back</a>
                <p class="mx-auto"><strong>Total Student - </strong>{{$student->total()}}</p>
                  <form class="d-flex" role="search" method="GET">
                    <input class="form-control" type="search" placeholder="Search" aria-label="Search" name="search"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                  </form>
                <a href="view-student" class="btn btn-dark">Reset</a>
              </div>

              <div class="tab">
                <table class="table">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Gender</th>
                      <th>Department</th>
                      <th>Image</th>
                      <th>Book Name</th>
                      <th>Book Type</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($student as $key => $val)
                      <tr>
                        <td>{{++$key}}</td>
                        <td>{{$val->firstName}}</td>
                        <td>{{$val->lastName}}</td>
                        <td>{{$val->email}}</td>
                        <td>{{$val->phone}}</td>
                        <td>{{$val->gender == 'M' ? 'Male' : 'Female'}}</td>
                        <td>{{$val->department}}</td>
                        <td><img src="{{ asset('storage/uploads/'. $val->image)}}" alt="" class="imgOne"></td>
                        <td>
                          @forelse($val->books as $book)
                            <span class="badge bg-success">{{$book->book_name}}</span><br>
                          @empty
                            <p> - </p>
                          @endforelse
                        </td>
                        <td>
                          @forelse($val->books as $book)
                            <span class="badge bg-success">{{$book->book_type}}</span><br>
                          @empty
                            <p> - </p>
                          @endforelse
                        </td>
                        <td><span class="badge bg-success">{{$val->status == 1 ? 'Active' : 'Not Active'}}</span></td>
                        <td class="d-flex gap-2">
                          <a href="/edit-student/{{$val->id}}" class="btn btn-primary">Edit</a>
                          <a href="/delete-student/{{$val->id}}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete')">Delete</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="my-5">
                {{$student->links('pagination::bootstrap-5')}}
              </div>
          </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>