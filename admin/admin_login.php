<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include '../db.php';

$message = "";


// ==========================================
// HANDLE ADMIN LOGIN
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    if (empty($email) || empty($password)) {

        $message = "Please enter your email and password.";

    } else {

        $sql = "SELECT *
                FROM admins
                WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);


        if (!$stmt) {

            $message = "Database error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $email
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);


            if (mysqli_num_rows($result) === 1) {

                $admin = mysqli_fetch_assoc($result);


                if (password_verify(
                    $password,
                    $admin['password']
                )) {


                    $_SESSION['admin_id'] =
                        $admin['admin_id'];

                    $_SESSION['admin_name'] =
                        $admin['first_name'] . " " .
                        $admin['last_name'];

                    $_SESSION['admin_email'] =
                        $admin['email'];


                    header(
                        "Location: dashboard.php"
                    );

                    exit();


                } else {

                    $message =
                        "Incorrect password.";

                }


            } else {

                $message =
                    "Admin account not found.";

            }


            mysqli_stmt_close($stmt);

        }

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Super Admin Login | Haus of Beauty
    </title>


    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<div class="admin-login-page">


    <div class="admin-login-card">


        <h1>
            Haus of Beauty
        </h1>


        <h2>
            Super Admin Login
        </h2>


        <p>
            Administration Portal
        </p>


        <?php if (!empty($message)): ?>

            <div class="error-message">

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php endif; ?>


        <form
            action="admin_login.php"
            method="POST"
        >


            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter admin email"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter admin password"
                    required
                >

            </div>


            <button
                type="submit"
                class="btn"
            >

                Login

            </button>


        </form>


    </div>


</div>


</body>

</html>