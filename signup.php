<?php
require_once('pagetitles.php');
$page_title = GV_SIGNUP_PAGE;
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
    margin-top:40px;
    background:#1e1e1e;
    border:none;
}

</style>

</head>

<body>

<div class="container">

<div class="card">
<div class="card-body">

<h1 class="text-info">GameVault Sign Up</h1>

<hr>

<?php

$display_form = true;

if(isset($_POST['signup_submission']))
{
    require_once('dbconnection.php');

    $dbc = mysqli_connect(DB_HOST, DB_USER,
        DB_PASSWORD, DB_NAME);

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $user_name = trim($_POST['user_name']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM user WHERE user_name = ?";

    $stmt = mysqli_prepare($dbc, $query);

    mysqli_stmt_bind_param($stmt, "s", $user_name);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 0)
    {
        $password_hash =
            password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO user
        (user_name, password_hash,
        first_name, last_name, email)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($dbc, $query);

        mysqli_stmt_bind_param($stmt,
            "sssss",
            $user_name,
            $password_hash,
            $first_name,
            $last_name,
            $email);

        mysqli_stmt_execute($stmt);

        echo "<div class='alert alert-success'>
                Account Created Successfully
              </div>";

        $display_form = false;
    }
    else
    {
        echo "<div class='alert alert-danger'>
                Username already exists
              </div>";
    }
}

?>

<?php if($display_form): ?>

<form method="POST">

<input class="form-control mb-3"
name="first_name"
placeholder="First Name"
required>

<input class="form-control mb-3"
name="last_name"
placeholder="Last Name"
required>

<input class="form-control mb-3"
name="email"
type="email"
placeholder="Email"
required>

<input class="form-control mb-3"
name="user_name"
placeholder="Username"
required>

<input class="form-control mb-2"
type="password"
id="password"
name="password"
placeholder="Password"
required>

<div class="form-check mb-3">
<input type="checkbox"
class="form-check-input"
onclick="togglePassword()">

<label class="form-check-label">
Show Password
</label>
</div>

<button class="btn btn-info"
name="signup_submission">
Sign Up
</button>

<a href="login.php"
class="btn btn-secondary">
Login
</a>

</form>

<?php endif; ?>

</div>
</div>

</div>

<script>

function togglePassword() {
    var password_entry =
        document.getElementById("password");

    if (password_entry.type === "password") {
        password_entry.type = "text";
    } else {
        password_entry.type = "password";
    }
}

</script>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"
crossorigin="anonymous"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"
crossorigin="anonymous"></script>

</body>
</html>
