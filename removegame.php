<?php
session_start();

require_once('pagetitles.php');
$page_title = GV_REMOVE_PAGE;

require_once('authorizeaccess.php');
require_once('dbconnection.php');
require_once('gamelistingfilefunctions.php');

$dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (!$dbc)
{
    die("Database connection failed.");
}

/* DELETE GAME */
if (isset($_POST['delete']))
{
    $id = $_POST['id'];
    $lookup = mysqli_prepare($dbc, 'SELECT image_file FROM games WHERE id = ?');
    mysqli_stmt_bind_param($lookup, 'i', $id);
    mysqli_stmt_execute($lookup);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($lookup));
    if (!$existing) { http_response_code(404); exit('Game not found.'); }
    $image = $existing['image_file'];

    $query = "DELETE FROM games WHERE id = ?";

    $stmt = mysqli_prepare($dbc, $query);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // Remove image from folder
    removeGameImage($image);

    header("Location: index.php");
    exit;
}

/* CANCEL DELETE */
if (isset($_POST['cancel']))
{
    header("Location: index.php");
    exit;
}

/* GET GAME */
if (!isset($_GET['id']))
{
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$query = "SELECT * FROM games WHERE id = ?";

$stmt = mysqli_prepare($dbc, $query);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) != 1)
{
    echo "<h3 class='text-danger text-center mt-5'>Game Not Found</h3>";
    exit;
}

$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>

    <title><?= $page_title ?></title>

    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded mb-4">

                <a class="navbar-brand" href="index.php">
                    <i class="fas fa-gamepad"></i> GameVault
                </a>

                <div class="ml-auto">

                    <a href="index.php" class="btn btn-outline-light btn-sm">
                        Home
                    </a>

                    <a href="logout.php" class="btn btn-danger btn-sm">
                        Logout
                    </a>

                </div>

            </nav>

            <div class="text-center">

                <h2 class="text-danger mb-4">
                    Confirm Delete
                </h2>

                <img src="<?= htmlspecialchars($row['image_file']) ?>"
                     class="img-fluid rounded shadow mb-4"
                     style="max-height:300px;">

                <h3>
                    <?= htmlspecialchars($row['title']) ?>
                </h3>

                <p class="lead">
                    Are you sure you want to permanently delete this game?
                </p>

            </div>

            <form method="POST" class="text-center mt-4">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <input type="hidden"
                       name="id"
                       value="<?= $row['id'] ?>">

                <input type="hidden"
                       name="image"
                       value="<?= htmlspecialchars($row['image_file'], ENT_QUOTES) ?>">

                <button type="submit"
                        name="delete"
                        class="btn btn-danger btn-lg">

                    <i class="fas fa-trash-alt"></i>
                    Delete Game
                </button>

                <button type="submit"
                        name="cancel"
                        class="btn btn-secondary btn-lg">

                    Cancel
                </button>

            </form>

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
