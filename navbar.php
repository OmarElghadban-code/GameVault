<?php require_once('session.php'); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">

    <a class="navbar-brand" href="index.php">
        <i class="fas fa-gamepad"></i> GameVault
    </a>

    <button class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#navbarNav">

        <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav mr-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-home"></i>
                    Home
                </a>
            </li>

            <?php if (isAdmin()): ?>

                <li class="nav-item">
                    <a class="nav-link" href="addgame.php">
                        <i class="fas fa-plus-circle"></i>
                        Add Game
                    </a>
                </li>

            <?php endif; ?>

        </ul>

        <ul class="navbar-nav ml-auto">

            <?php if (isset($_SESSION['user_id'])): ?>

                <li class="nav-item">

                    <span class="navbar-text text-white mr-3">

                        <i class="fas fa-user"></i>

                        Welcome,
                        <strong>
                            <?= htmlspecialchars($_SESSION['user_name']) ?>
                        </strong>

                    </span>

                </li>

                <li class="nav-item">

                    <a class="nav-link btn btn-danger text-white px-3"
                       href="logout.php">

                        <i class="fas fa-sign-out-alt"></i>
                        Logout

                    </a>

                </li>

            <?php else: ?>

                <li class="nav-item">

                    <a class="nav-link"
                       href="login.php">

                        <i class="fas fa-sign-in-alt"></i>
                        Login

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="signup.php">

                        <i class="fas fa-user-plus"></i>
                        Sign Up

                    </a>

                </li>

            <?php endif; ?>

        </ul>

    </div>

</nav>
