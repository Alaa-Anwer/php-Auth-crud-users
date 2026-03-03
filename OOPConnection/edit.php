<?php
require "DB.php";

$db = DB::getInstance();

if (isset($_POST['update'])) {
    $data = [
        'name' => $_POST['name'],
        'email' => $_POST['email']
    ];

    $db->update("users", $data, $_POST['id']);
    header("location:allusers.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("location:allusers.php");
    exit;
}

$user = $db->show("users", $_GET['id']);
?>

<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5 col-md-6">
        <form method="POST">

            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <input type="text" name="name"
                value="<?= htmlspecialchars($user['name']) ?>"
                class="form-control mb-3">

            <input type="email" name="email"
                value="<?= htmlspecialchars($user['email']) ?>"
                class="form-control mb-3">

            <button type="submit" name="update"
                class="btn btn-primary w-100">
                Update
            </button>

        </form>
    </div>

</body>

</html>