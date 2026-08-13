<?php

include 'db.php';

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];


    // Check if passwords match
    if ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        // Check if email already exists
        $check_sql = "SELECT customer_id FROM customers WHERE email = ?";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($check_stmt);

        mysqli_stmt_store_result($check_stmt);


        if (mysqli_stmt_num_rows($check_stmt) > 0) {

            $message = "An account with this email already exists.";
            $message_type = "error";

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // Insert new customer
            $sql = "INSERT INTO customers
                    (first_name, last_name, phone, email, password)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);


            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssss",
                    $first_name,
                    $last_name,
                    $phone,
                    $email,
                    $hashed_password
                );


                if (mysqli_stmt_execute($stmt)) {

                    $message = "Registration successful! You can now login.";
                    $message_type = "success";

                } else {

                    $message = "Registration failed. Please try again.";
                    $message_type = "error";

                }


                mysqli_stmt_close($stmt);

            } else {

                $message = "Something went wrong. Please try again.";
                $message_type = "error";

            }

        }


        mysqli_stmt_close($check_stmt);

    }

}

?>

<?php include 'header.php'; ?>


<section class="page-banner">

    <div class="container">

        <h1>Create an Account</h1>

        <p>
            Join Haus of Beauty and enjoy easy online appointment booking.
        </p>

    </div>

</section>


<section class="register-section">

    <div class="container">

        <div class="register-card">

            <h2>Customer Registration</h2>


            <?php if ($message != ""): ?>

                <p class="<?php echo $message_type; ?>-message">

                    <?php echo htmlspecialchars($message); ?>

                </p>

            <?php endif; ?>


            <form action="register.php" method="POST">


                <div class="form-group">

                    <label for="first_name">
                        First Name
                    </label>

                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        placeholder="Enter your first name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="last_name">
                        Last Name
                    </label>

                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        placeholder="Enter your last name"
                        required
                    >

                </div>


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

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="07XXXXXXXX"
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
                        placeholder="Create a password"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn"
                >
                    Register
                </button>


            </form>


            <p class="login-link">

                Already have an account?

                <a href="login.php">
                    Login Here
                </a>

            </p>


        </div>

    </div>

</section>


<?php include 'footer.php'; ?>