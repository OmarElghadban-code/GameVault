<?php

require_once('session.php');

require_once('dbconnection.php');

$dbc = mysqli_connect(DB_HOST,
    DB_USER,
    DB_PASSWORD,
    DB_NAME);

$query = "SELECT * FROM games
          ORDER BY title";

$result = mysqli_query($dbc, $query);

?>

<!DOCTYPE html>
<html>
<head>

<title>GameVault</title>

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
}

.table{
    color:white;
}

.navbar{
    margin-bottom:20px;
}

img{
    border-radius:10px;
}

</style>

</head>

<body>

<?php require_once('navbar.php'); ?>

<div class="container">

<div class="card">
<div class="card-body">

<h1 class="text-info">
GameVault Library
</h1>

<?php if (isAdmin()): ?><a href="addgame.php"
class="btn btn-primary mb-4">
Add Game
</a><?php endif; ?>

<table class="table table-striped">

<tr>
<th>Image</th>
<th>Title</th>
<th>Platform</th>
<th>Genre</th>
<?php if (isAdmin()): ?><th>Edit</th>
<th>Delete</th><?php endif; ?>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td>
<img src="<?= htmlspecialchars($row['image_file'], ENT_QUOTES) ?>"
width="80">
</td>

<td>
<a href="gamedetails.php?id=<?= $row['id'] ?>">
<?= htmlspecialchars($row['title']) ?>
</a>
</td>

<td>
<?= htmlspecialchars($row['platform']) ?>
</td>

<td>
<?= htmlspecialchars($row['genre']) ?>
</td>

<?php if (isAdmin()): ?>
<td>
<a href="editgame.php?id=<?= $row['id'] ?>">
<i class="fas fa-edit"></i>
</a>
</td>

<td>
<a href="removegame.php?id=<?= $row['id'] ?>">
<i class="fas fa-trash-alt text-danger"></i>
</a>
</td>
<?php endif; ?>
</tr>

<?php endwhile; ?>

</table>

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
