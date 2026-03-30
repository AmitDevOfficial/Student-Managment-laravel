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
          <h1>Login Student</h1>

            @if(session('error'))
                  <p class="text-danger">{{session('error')}}</p>
            @endif

            <form action="/login" method="post" class="my-5">
              @csrf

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

              <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
        <div class="col-6">
          <a href="/" class="btn btn-primary fs-4 px-5 py-4 float-end">Register</a>
        </div> 
        </div>     
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>