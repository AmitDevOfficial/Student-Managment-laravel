<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <style>
    .imageTwo{
      width: 300px;
      border-radius: 300px;
    }
  </style>
  <body>
    <div class="container my-5">
        <div class="col-6">
          <h1>Edit Student</h1>
            <form action="/update-student/{{$student->id}}" method="post" enctype="multipart/form-data" class="my-5">
              @csrf
              <div class="mb-3">
                <label for="" class="form-label">First Name</label>
                <input type="text" class="form-control" name="firstName" value="{{$student->firstName}}">
                @error('firstName')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Last Name</label>
                <input type="text" class="form-control" name="lastName" value="{{$student->lastName}}">
                 @error('lastName')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{$student->email}}">
                 @error('email')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="{{$student->phone}}">
              </div>

              <div class="mb-3">
                <img src="{{asset('storage/uploads/'.$student->image)}}" alt="" class="imageTwo" id="previewImage">
                <input type="file" class="form-control my-2" name="image" id="imageUpload">
              </div>

              <button type="submit" class="btn btn-primary">Submit</button>

            </form>
        </div>      
    </div>
    <script>
      imageUpload.onchange = e => previewImage.src = URL.createObjectURL(e.target.files[0])
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>