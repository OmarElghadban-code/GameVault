<?php
require_once('pagetitles.php');
$page_title = GV_EDIT_PAGE;

require_once('authorizeaccess.php');
require_once('dbconnection.php');
require_once('gamelistingfilefunctions.php');

$dbc = mysqli_connect(
    DB_HOST,
    DB_USER,
    DB_PASSWORD,
    DB_NAME
);

$display_form = true;

$id = 0;

$title = "";
$platform = "";
$genre = "";
$release_year = "";
$developer = "";
$image = "";

if (isset($_GET['id']))
{
    $id = (int)$_GET['id'];

    $query = "SELECT * FROM games
              WHERE id = ?";

    $stmt = mysqli_prepare($dbc, $query);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);

        $title = $row['title'];
        $platform = $row['platform'];
        $genre = $row['genre'];
        $release_year = $row['release_year'];
        $developer = $row['developer'];
        $image = $row['image_file'];
    }
}

if (isset($_POST['submit']))
{
    $id = (int)$_POST['id'];

    $title = trim($_POST['title']);
    $platform = trim($_POST['platform']);
    $genre = trim($_POST['genre']);
    $release_year = trim($_POST['release_year']);
    $developer = trim($_POST['developer']);

    $stmt = mysqli_prepare($dbc, 'SELECT image_file FROM games WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$existing) { http_response_code(404); exit('Game not found.'); }
    $old_image = $existing['image_file'];

    $error = validateGameImageFile();

    if (empty($error))
    {
        $new_image = addGameImageReturnPath();

        if (empty($new_image))
        {
            $new_image = $old_image;
        }
        else
        {
            // Remove the previous image after the database update.
        }

        $query = "UPDATE games
                  SET title = ?,
                      platform = ?,
                      genre = ?,
                      release_year = ?,
                      developer = ?,
                      image_file = ?
                  WHERE id = ?";

        $stmt = mysqli_prepare($dbc, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssissi",
            $title,
            $platform,
            $genre,
            $release_year,
            $developer,
            $new_image,
            $id
        );

        mysqli_stmt_execute($stmt);
        if ($new_image !== $old_image) removeGameImage($old_image);

        $display_form = false;
?>

<!DOCTYPE html>
<html>
<head>

<title><?= $page_title ?></title>

<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">

<style>

body{
    background:#121212;
    color:white;
}

.card{
    background:#1e1e1e;
    border:none;
    margin-top:30px;
}

.table{
    color:white;
}

</style>

</head>

<body>

<div class="container">

<div class="card">
<div class="card-body">

<h2 class="text-success">
Game Updated Successfully
</h2>

<hr>

<div class="row">

<div class="col-md-4">

<img src="<?= htmlspecialchars($new_image, ENT_QUOTES) ?>"
class="img-fluid rounded">

</div>

<div class="col-md-8">

<table class="table">

<tr>
<th>Title</th>
<td><?= htmlspecialchars($title) ?></td>
</tr>

<tr>
<th>Platform</th>
<td><?= htmlspecialchars($platform) ?></td>
</tr>

<tr>
<th>Genre</th>
<td><?= htmlspecialchars($genre) ?></td>
</tr>

<tr>
<th>Release Year</th>
<td><?= htmlspecialchars($release_year) ?></td>
</tr>

<tr>
<th>Developer</th>
<td><?= htmlspecialchars($developer) ?></td>
</tr>

</table>

<a href="index.php"
class="btn btn-success">
Back to Library
</a>

<a href="editgame.php?id=<?= $id ?>"
class="btn btn-primary">
Edit Again
</a>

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

<?php
    }
    else
    {
        echo "<div class='alert alert-danger'>
                $error
              </div>";
    }
}

if ($display_form):
?>

<!DOCTYPE html>
<html>
<head>

<title><?= $page_title ?></title>

<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">

<style>

body{
    background:#121212;
    color:white;
}

.card{
    background:#1e1e1e;
    border:none;
    margin-top:30px;
}

.form-control{
    background:#2a2a2a;
    color:white;
    border:none;
}

.form-control:focus{
    background:#2a2a2a;
    color:white;
}

.table{
    color:white;
}

img{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">
<div class="card-body">

<h1 class="text-warning">
Edit Game
</h1>

<hr>

<a href="index.php"
class="btn btn-secondary mb-4">
Back to Library
</a>

<form method="POST"
enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

<input type="hidden"
name="id"
value="<?= $id ?>">

<input type="hidden"
name="old_image"
value="<?= htmlspecialchars($image, ENT_QUOTES) ?>">

<input class="form-control mb-3"
name="title"
value="<?= htmlspecialchars($title) ?>"
required>

<input class="form-control mb-3"
name="platform"
value="<?= htmlspecialchars($platform) ?>"
required>

<input class="form-control mb-3"
name="genre"
value="<?= htmlspecialchars($genre) ?>"
required>

<input class="form-control mb-3"
type="number"
name="release_year"
value="<?= htmlspecialchars($release_year) ?>"
required>

<input class="form-control mb-3"
name="developer"
value="<?= htmlspecialchars($developer) ?>"
required>

<p>Current Image</p>

<img src="<?= htmlspecialchars($image, ENT_QUOTES) ?>"
width="200"
class="mb-3">

<input type="file"
name="game_image"
class="form-control mb-4">

<button class="btn btn-warning"
name="submit">
Update Game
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

<?php endif; ?>
