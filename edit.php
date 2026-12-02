<?php
include "db.php";
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conn->prepare("select * from menu where id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();
    $user = $sql->get_result()->fetch_assoc();
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $food = $_POST["food"];
    $price = $_POST["price"];
    $adate= $_POST["adate"];
    $descrip = $_POST["descrip"];
    $date = $_POST["date"];

    $sql = $conn->prepare("update menu set dish_name = ?, email = ?,food_type = ?, price= ? , available_date= ? , description = ? where id = ?");

    $sql->bind_param("sssssdsi", $name, $email, $mobile, $designation, $depart, $salary, $date, $id);
    $sql->execute();
    if (empty($name)|| empty($category) || empty($food) || empty($price) || empty($adate) || empty($descrip)) {
        echo "<script> alert('feild is require')</script>";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script> alert('email is invalid')</script>";
    } else {
        header('Location:dashboard.php');
    }
}


?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Edit-menu</title>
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
        <div
            class="container text-center my-4">
            <h2>Update the menu </h2>
        </div>
        <div
            class="container col-5 shadow border rounded p-5 my-4">

            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Dish Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value="<?= $user["dish_name"] ?>"/>


                    <div class="mb-3">
                        <label for="" class="form-label">Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="category"
                            id=""
                            aria-describedby=""
                            placeholder="" 
                            value="<?= $user["category"] ?>"/>

                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Food Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                             value="<?= $user["food_type"] ?>" />

                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Price</label>
                        <input
                            type="text"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder="" 
                            value="<?= $user["price"] ?>"/>

                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Available Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="adate"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["available_date"] ?>" />

                    </div>


                    <div class="mb-3">
                        <label for="" class="form-label">Decripation</label>
                        <textarea class="form-control" name="descrip" id="" rows="3"></textarea>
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
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>