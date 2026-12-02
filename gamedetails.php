<?php
require_once('dbconnection.php');

if (!isset($_GET['id']))
{
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

$query = "SELECT * FROM games WHERE id = ?";
$stmt = mysqli_prepare($dbc, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) != 1)
{
    echo "<h3 class='text-danger text-center mt-5'>No Game Found</h3>";
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Game Details</title>

    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <?php require_once('navbar.php'); ?>

            <div class="row">

                <div class="col-md-4 text-center">

                    <img src="<?= htmlspecialchars($row['image_file']) ?>"
                         class="img-fluid rounded shadow"
                         style="max-height:400px;">

                </div>

                <div class="col-md-8">

                    <h1 class="mb-4">
                        <?= htmlspecialchars($row['title']) ?>
                    </h1>

                    <table class="table table-bordered table-striped">

                        <tr>
                            <th width="30%">Platform</th>
                            <td><?= htmlspecialchars($row['platform']) ?></td>
                        </tr>

                        <tr>
                            <th>Developer</th>
                            <td><?= htmlspecialchars($row['developer']) ?></td>
                        </tr>

                        <tr>
                            <th>Genre</th>
                            <td><?= htmlspecialchars($row['genre']) ?></td>
                        </tr>

                        <tr>
                            <th>Release Year</th>
                            <td><?= htmlspecialchars($row['release_year']) ?></td>
                        </tr>

                        <tr>
                            <th>Rating</th>
                            <td><?= htmlspecialchars($row['rating'] ?? 'N/A') ?></td>
                        </tr>

                    </table>

                    <div class="mt-4">

                        <?php if (isAdmin()): ?>
<a href="editgame.php?id=<?= $row['id'] ?>"
                           class="btn btn-primary">

                            <i class="fas fa-edit"></i>
                            Edit Game
                        </a>

                        <a href="removegame.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger">

                            <i class="fas fa-trash"></i>
                            Delete Game
                        </a>

                        <?php endif; ?>
<a href="index.php"
                           class="btn btn-secondary">

                            Back
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"
        crossorigin="anonymous"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"
        crossorigin="anonymous"></script>

</body>
</html>
