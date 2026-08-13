<?php

session_start();

include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];


    // Find customer by email
    $sql = "SELECT customer_id, first_name, last_name, email, password
            FROM customers
            WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);


    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);


        // Check if customer exists
        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);


            // Verify password
            if (password_verify($password, $user['password'])) {


                // Store customer information in session
                $_SESSION['customer_id'] = $user['customer_id'];

                $_SESSION['customer_name'] =
                    $user['first_name'] . ' ' . $user['last_name'];

                $_SESSION['customer_email'] =
                    $user['email'];


                // Redirect customer
                header("Location: myappointments.php");

                exit();


            } else {

                $message = "Incorrect email or password.";

            }


        } else {

            $message = "Incorrect email or password.";

        }


        mysqli_stmt_close($stmt);


    } else {

        $message = "Something went wrong. Please try again.";

    }

}

?>


<?php include 'header.php'; ?>


<section class="page-banner">

    <div class="container">

        <h1>Customer Login</h1>

        <p>
            Welcome back! Sign in to manage your Haus of Beauty appointments.
        </p>

    </div>

</section>


<section class="login-section">

    <div class="container">

        <div class="login-card">


            <h2>Customer Login</h2>


            <?php if ($message != ""): ?>

                <p class="error-message">

                    <?php echo htmlspecialchars($message); ?>

                </p>

            <?php endif; ?>


            <form
                action="login.php"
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
                        placeholder="Enter your email"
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
                        placeholder="Enter your password"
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


            <p class="register-link">

                Don't have an account?

                <a href="register.php">
                    Create one here
                </a>

            </p>


        </div>

    </div>

</section>


<?php include 'footer.php'; ?>