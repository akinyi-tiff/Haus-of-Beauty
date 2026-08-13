<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<header class="admin-header">

    <div class="admin-logo">

        <h1>
            VIMAX Salons
        </h1>

        <p>
            Administration Portal
        </p>

    </div>


    <div class="admin-user">

        <span>

            Welcome,

            <?php

            echo htmlspecialchars(
                $_SESSION['admin_name'] ?? 'Admin'
            );

            ?>

        </span>


        <a
            href="logout.php"
            class="admin-logout"
        >
            Logout
        </a>

    </div>

</header>


<nav class="admin-nav">

    <a href="dashboard.php">
        Dashboard
    </a>

    <a href="customer.php">
        Customers
    </a>

    <a href="staff.php">
        Staff
    </a>

    <a href="branches.php">
        Branches
    </a>

    <a href="services.php">
        Services
    </a>

    <a href="stylist_services.php">
        Stylist Services
    </a>

    <a href="appointments.php">
        Appointments
    </a>

    <a href="payments.php">
        Payments
    </a>

</nav>