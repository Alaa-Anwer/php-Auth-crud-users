<?php
require "DB.php";

$database = DB::getInstance();
$allUsers = $database->index("users");
?>

<!DOCTYPE html>
<html>

<head>
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="mb-4">All Users</h2>

        <a href="create.php" class="btn btn-success mb-3">
            Add New User
        </a>

        <div class="row">
            <?php if (!empty($allUsers)): ?>
                <?php foreach ($allUsers as $user): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card shadow p-3">
                            <h5><?= htmlspecialchars($user['name']) ?></h5>
                            <p><?= htmlspecialchars($user['email']) ?></p>

                            <a href="show.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Show</a>
                            <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No Users Found</p>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>