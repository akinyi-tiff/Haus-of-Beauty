<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a customer is logged in
$isLoggedIn = isset($_SESSION['customer_id']);

// Get customer name
$customerName = $isLoggedIn ? $_SESSION['customer_name'] : '';

// Get initials
$initials = '';

if ($isLoggedIn && !empty($customerName)) {
    $nameParts = explode(' ', trim($customerName));

    $initials = strtoupper(substr($nameParts[0], 0, 1));

    if (count($nameParts) > 1) {
        $initials .= strtoupper(substr($nameParts[1], 0, 1));
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Haus of Beauty | Elevate Your Look</title>

    <link rel="stylesheet" href="style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

</head>

<body>

<header>

    <div class="logo">

        <h1>Haus of Beauty</h1>

        <p>Elevate Your Look</p>

    </div>


    <nav>

        <ul>

            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="about.php">About</a>
            </li>

            <li>
                <a href="services.php">Services</a>
            </li>

            <li>
                <a href="book.php">Book Appointment</a>
            </li>

            <li>
                <a href="contact.php">Contact</a>
            </li>


            <?php if ($isLoggedIn) { ?>

                <!-- My Appointments -->
                <li>
                    <a href="myappointments.php">
                        My Appointments
                    </a>
                </li>


                <!-- Customer Profile -->
                <li class="profile-menu">

                    
                    <div class="profile-button">
                        <span class="profile-initials">
                            <?php echo htmlspecialchars($initials); ?>
                        </span>

</div>


                    <!-- Profile Dropdown -->
                    <div class="profile-dropdown">

                        <div class="profile-header">

                            <span class="profile-large">
                                <?php echo htmlspecialchars($initials); ?>
                            </span>

                            <div>
                                <strong>
                                    <?php echo htmlspecialchars($customerName); ?>
                                </strong>

                                <small>
                                    Customer
                                </small>
                            </div>

                        </div>


                        <div class="dropdown-divider"></div>


                        <a href="myappointments.php">
                            My Appointments
                        </a>

                        <a href="logout.php" class="logout-link">
                            Logout
                        </a>

                    </div>

                </li>


            <?php } else { ?>


                <!-- Login and Register for visitors -->

                <li>
                    <a href="login.php">Login</a>
                </li>

                <li>
                    <a href="register.php">Register</a>
                </li>


            <?php } ?>

        </ul>

    </nav>

</header>