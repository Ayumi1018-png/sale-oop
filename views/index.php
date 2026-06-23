<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <div>
        <div class="container w-25 mx-auto mt-5">
            <div class="row">
                <div class="col text-center mb-3">
                    <h1 class="text-primary mb-0 fw-bold ">LOGIN <i class="fa-solid fa-right-from-bracket"></i></h1>
                </div>
            </div>

            <form action="../actions/login.php" method="post">
                <div class="row mb-3">
                    <div class="col-3">
                        <label for="username" class="form-label col-form-label fw-light">Username</label>
                    </div>
                    <div class="col-9">
                        <input type="text" name="username" id="username" class="form-control fw-light" maxlength="15" placeholder="Username" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-3">
                        <label for="password" class="form-label fw-light col-form-label">Password</label>
                    </div>
                    <div class="col-9">
                        <input type="password" name="password" id="password" class="form-control fw-light" minlength="8" placeholder="Password" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-3"></div>
                    <div class="col-9">
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-3"></div>
                    <div class="col-9 text-center">
                        <span class="mt-3"><a href="registration.php" class="btn btn-danger w-75">Create an Account</a></span>
                    </div>
                </div>
            </form>
        </div>
    </div>


</body>

</html>