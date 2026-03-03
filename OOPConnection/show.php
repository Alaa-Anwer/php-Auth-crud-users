<?php
require "DB.php";

$db = DB::getInstance();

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
        <div class="card shadow p-4">
            <h3><?= htmlspecialchars($user['name']) ?></h3>
            <p>Email: <?= htmlspecialchars($user['email']) ?></p>

            <a href="allusers.php" class="btn btn-secondary w-100">
                Back
            </a>
        </div>
    </div>

</body>

</html>