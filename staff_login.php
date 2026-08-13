<?php

session_start();

require_once 'db.php';


// ==========================================
// CHECK IF ALREADY LOGGED IN
// ==========================================

if (isset($_SESSION['staff_id'])) {

    header("Location: staff_dashboard.php");
    exit();

}


// ==========================================
// LOGIN MESSAGE
// ==========================================

$message = "";


// ==========================================
// PROCESS STAFF LOGIN
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    // Check that both fields were entered

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";

    } else {

        // ==========================================
        // FIND STAFF ACCOUNT
        // ==========================================

        $sql = "SELECT
                    staff_id,
                    first_name,
                    last_name,
                    email,
                    password,
                    specialization,
                    branch_id
                FROM staff
                WHERE email = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $email
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);


            // ==========================================
            // CHECK IF STAFF ACCOUNT EXISTS
            // ==========================================

            if ($result && mysqli_num_rows($result) === 1) {

                $staff = mysqli_fetch_assoc($result);


                // ==========================================
                // VERIFY PASSWORD
                // ==========================================

                if (
                    password_verify(
                        $password,
                        $staff['password']
                    )
                ) {

                    // ==========================================
                    // CREATE STAFF SESSION
                    // ==========================================

                    $_SESSION['staff_id'] =
                        $staff['staff_id'];

                    $_SESSION['staff_name'] =
                        $staff['first_name']
                        . " "
                        . $staff['last_name'];

                    $_SESSION['staff_email'] =
                        $staff['email'];

                    $_SESSION['staff_specialization'] =
                        $staff['specialization']
                        ?? 'Staff';

                    $_SESSION['staff_branch_id'] =
                        $staff['branch_id'];


                    // ==========================================
                    // REDIRECT TO STAFF DASHBOARD
                    // ==========================================

                    header(
                        "Location: staff_dashboard.php"
                    );

                    exit();

                } else {

                    $message =
                        "Incorrect email or password.";

                }

            } else {

                $message =
                    "Incorrect email or password.";

            }


            mysqli_stmt_close($stmt);

        } else {

            $message =
                "Unable to process login. Please try again.";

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
        Staff Login | Haus of Beauty
    </title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body class="staff-login-page">


    <div class="container">

        <h1>
            Staff Login
        </h1>

        <p>
            Welcome to the Haus of Beauty Staff Portal.
        </p>


        <div class="login-card">

            <h2>
                Staff Login
            </h2>


            <?php if (!empty($message)): ?>

                <p class="error-message">

                    <?php

                    echo htmlspecialchars($message);

                    ?>

                </p>

            <?php endif; ?>


            <form
                action="staff_login.php"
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
                        placeholder="Enter your staff email"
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
                        placeholder="Enter your staff password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn"
                >

                    Staff Login

                </button>


            </form>

        </div>

    </div>


</body>

</html>