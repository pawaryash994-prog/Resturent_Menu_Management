<?php

include 'db.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = $conn->prepare("DELETE FROM menu WHERE id = ?");

    $sql->bind_param("i", $id);

    if ($sql->execute()) {

        echo"<script>
        alert ('Are you sure you want to delete this menu item?');
        window.location.href='dashboard.php';
        </script>";
    } else {

        echo "Error deleting item: " ;

    }
}
?>