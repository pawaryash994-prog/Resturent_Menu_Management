<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){

   
    $email = $_POST["email"];
    $pass = $_POST["pass"];

    $sql = $conn->prepare("SELECT name, password FROM users WHERE email= ?");

    $sql ->bind_param("s",$email);
    $sql->execute();
    $sql->bind_result($name, $password );
    $sql->fetch();

    if(password_verify($pass,$password)){

     $_SESSION["user"] = $name;
        
        header('location:dashboard.php');
    }else{
        echo"<script> alert('email or password is invallid')</script>";
    }

    
}

?>


<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>login form</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <!-- place navbar here -->
    </header>
    <main>


        <h3 class="text-center">Login Form</h3>

        <div
            class="container col-5 border shadow rounded p-4 my-4">

            <form action="" method="post">




                <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="emailHelpId"
                        placeholder="abc@mail.com" />

                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="pass"
                        id=""
                        placeholder="" />
                </div>

                <div class="text-center">

                    <button
                        type="submit"
                        class="btn btn-primary">
                        Submit
                    </button>

                </div>

            </form>


        </div>


    </main>
    <footer>



    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>


