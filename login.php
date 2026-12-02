<?php
ob_start();
session_start();

require_once('pagetitles.php');
$page_title = GV_LOGIN_PAGE;
?>

<!DOCTYPE html>
<html>
<head>

<title><?= $page_title ?></title>

<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

<style>

body{
    background:#121212;
    color:white;
}

.card{
    margin-top:50px;
    background:#1e1e1e;
}

</style>

</head>

<body>

<div class="container">

<div class="card">
<div class="card-body">

<h1 class="text-info">GameVault Login</h1>

<hr>

<?php

if(isset($_POST['login_submission']))
{
    require_once('dbconnection.php');

    $dbc = mysqli_connect(DB_HOST,
        DB_USER,
        DB_PASSWORD,
        DB_NAME);

    $user_name = $_POST['user_name'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user
              WHERE user_name = ?";

    $stmt = mysqli_prepare($dbc, $query);

    mysqli_stmt_bind_param($stmt,
        "s",
        $user_name);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);

        if(password_verify(
            $password,
            $row['password_hash']))
        {
            session_regenerate_id(true);
            $_SESSION['user_role'] = $row['role'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] =
                $row['user_name'];

            header("Location: index.php");
            exit();
        }
    }

    echo "<div class='alert alert-danger'>
            Invalid Username or Password
          </div>";
}

?>

<form method="POST">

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
name="login_submission">
Login
</button>

<a href="signup.php"
class="btn btn-secondary">
Create Account
</a>

</form>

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
