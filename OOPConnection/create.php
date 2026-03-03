<?php
require "DB.php";

$db = DB::getInstance();

if (isset($_POST['create'])) {
    $db->create("users", $_POST);
    header("location:allusers.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5 col-md-6">
        <form method="POST">

            <input type="text" name="name" class="form-control mb-3" placeholder="Name">
            <input type="email" name="email" class="form-control mb-3" placeholder="Email">
            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button type="submit" name="create"
                class="btn btn-success w-100">
                Create
            </button>

        </form>
    </div>

</body>

</html>