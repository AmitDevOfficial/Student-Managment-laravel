<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container my-5">
        <div class="row">
          <div class="col-6">
          <h1>Register Student</h1>
            <form action="/register-student" method="post" enctype="multipart/form-data" class="my-5">
              @csrf
              <div class="mb-3">
                <label for="" class="form-label">First Name</label>
                <input type="text" class="form-control" name="firstName">
                @error('firstName')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Last Name</label>
                <input type="text" class="form-control" name="lastName">
                 @error('lastName')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
                 @error('email')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input type="text" class="form-control" name="password">
                 @error('password')
                  <p class="text-danger">{{$message}}</p>
                @enderror
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone">
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Gender</label>
                <input type="radio" name="gender" value="M"> Male
                <input type="radio" name="gender" value="F"> Female
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Department</label>
                <select name="department" class="form-select">
                  <option value=" " selected>Chosse your Department</option>
                  <option value="PHP">PHP</option>
                  <option value="JAVA">JAVA</option>
                  <option value=".NET">.NET</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Image</label>
                <input type="file" class="form-control" name="image">
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Status</label>
                <input type="checkbox" name="status">
              </div>

              <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>     
        <div class="col-6">
          <a href="login" class="btn btn-primary fs-4 px-5 py-4 float-end">Login</a>
        </div>
        </div> 
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>