<?php
require "connection.php";

if (!isset($_GET['id'])) {
    header("location:index.php");
    exit;
}

$id = $_GET['id'];

$query = "SELECT * FROM users WHERE id=:id";
$stmt = $connection->prepare($query);
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow col-md-6 mx-auto">
            <div class="card-header bg-warning text-dark">
                <h4>Edit User</h4>
            </div>

            <div class="card-body">

                <form method="POST" action="server.php">

                    <input type="hidden" name="id" value="<?= $user['id'] ?>">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name"
                            class="form-control"
                            value="<?= htmlspecialchars($user['name']) ?>">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>">
                    </div>

                    <button type="submit" name="btn-update"
                        class="btn btn-primary w-100">
                        Update User
                    </button>

                </form>

            </div>
        </div>
    </div>

</body>

</html>