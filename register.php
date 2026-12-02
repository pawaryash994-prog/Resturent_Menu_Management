<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name=$_POST["name"];
    $email=$_POST["email"];
    $pass= password_hash($_POST["pass"],PASSWORD_DEFAULT);
    $mobile=$_POST["mobile"];
    $date=$_POST["date"];
    $food=$_POST["food"];
    $city=$_POST["city"];
    $address=$_POST["address"];


    $sql = $conn->prepare("INSERT INTO users( name,email,password,mobile,date_of_brith,food_preference, city,address)values(?,?,?,?,?,?,?,?)");

    $sql->bind_param("ssssssss",$name,$email,$pass,$mobile,$date,$food,$city,$address);


    if($sql->execute()){

    echo"data insert successfully";
    header("location:login.php");

    }

}


?>


<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Register</title>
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


        <h3 class="text-center">Register Form</h3>

        <div
            class="container col-5 border shadow rounded p-4 my-4">

            <form action="" method="post">

                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />

                </div>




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

                <div class="mb-3">
                    <label for="" class="form-label">Mobile No</label>
                    <input
                        type="number"
                        class="form-control"
                        name="mobile"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />

                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />

                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Food Preference</label>
                    <select
                        class="form-select form-select-md"
                        name="food"
                        id="">
                        <option selected>Select one</option>
                        <option value="vegetarian">vegetarian</option>
                        <option value="non-Vegetarian">non-Vegetarian</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <select
                        class="form-select form-select-md"
                        name="city"
                        id="">
                        <option selected>Select one</option>
                        <option value="Mumbai">Mumbai</option>
                        <option value="Pune">Pune</option>
                        <option value="Nashik">Nashik</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                    <textarea class="form-control" name="address" id="" rows="3"></textarea>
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


