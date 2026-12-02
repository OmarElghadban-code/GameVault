<?php
session_start();

require_once('pagetitles.php');
require_once('authorizeaccess.php');
require_once('dbconnection.php');
require_once('gamelistingfilefunctions.php');

$page_title = GV_ADD_PAGE;
$display_form = true;

$title = "";
$platform = "";
$genre = "";
$release_year = "";
$developer = "";
$image = ""; // initialize to avoid undefined variable

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $platform = trim($_POST['platform']);
    $genre = trim($_POST['genre']);
    $release_year = trim($_POST['release_year']);
    $developer = trim($_POST['developer']);

    $error = validateGameImageFile();

    if (empty($error)) {
        $image = addGameImageReturnPath();
        if (empty($image)) {
            $image = GV_DEFAULT_IMAGE;
        }

        $dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

        $query = "INSERT INTO games
                  (title, platform, genre, release_year, developer, image_file)
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param(
            $stmt,
            "sssiss",
            $title,
            $platform,
            $genre,
            $release_year,
            $developer,
            $image
        );
        mysqli_stmt_execute($stmt);

        $display_form = false;
    } else {
        echo "<div class='alert alert-danger'>$error</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $page_title ?></title>
   
   <link rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

<link rel="stylesheet"
      Href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
      
    <style>
        body { background:#121212; color:white; }
        .card { background:#1e1e1e; border:none; margin-top:30px; }
        .form-control { background:#2a2a2a; color:white; border:none; }
        .form-control:focus { background:#2a2a2a; color:white; }
        .table { color:white; }
    </style>
</head>
<body>

<?php require_once('navbar.php'); ?>

<div class="container">

<?php if (!$display_form): ?>
    <div class="card">
        <div class="card-body">
            <h2 class="text-success">Game Added Successfully</h2>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <img src="<?= htmlspecialchars($image, ENT_QUOTES) ?>" class="img-fluid rounded">
                </div>
                <div class="col-md-8">
                    <table class="table">
                        <tr><th>Title</th><td><?= htmlspecialchars($title) ?></td></tr>
                        <tr><th>Platform</th><td><?= htmlspecialchars($platform) ?></td></tr>
                        <tr><th>Genre</th><td><?= htmlspecialchars($genre) ?></td></tr>
                        <tr><th>Release Year</th><td><?= htmlspecialchars($release_year) ?></td></tr>
                        <tr><th>Developer</th><td><?= htmlspecialchars($developer) ?></td></tr>
                    </table>
                    <a href="addgame.php" class="btn btn-primary">Add Another Game</a>
                    <a href="index.php" class="btn btn-success">Back to Library</a>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="card">
        <div class="card-body">
            <h1 class="text-info">Add New Game</h1>
            <hr>
            <a href="index.php" class="btn btn-secondary mb-4">Back to Library</a>
            <form method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <input class="form-control mb-3" name="title" placeholder="Game Title" required>
                <input class="form-control mb-3" name="platform" placeholder="Platform" required>
                <input class="form-control mb-3" name="genre" placeholder="Genre" required>
                <input class="form-control mb-3" type="number" name="release_year" placeholder="Release Year" required>
                <input class="form-control mb-3" name="developer" placeholder="Developer" required>
                <label>Game Image</label>
                <input type="file" name="game_image" class="form-control mb-4">
                <button class="btn btn-primary" name="submit">Add Game</button>
            </form>
        </div>
    </div>
<?php endif; ?>

</div>



<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"
        crossorigin="anonymous"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"
        Crossorigin="anonymous"></script>
</body>
</html>
