<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include '../db.php';


// ==========================================
// CHECK IF ADMIN IS LOGGED IN
// ==========================================

if (!isset($_SESSION['admin_id'])) {

    header("Location: admin_login.php");
    exit();

}


// ==========================================
// GET ADMIN NAME
// ==========================================

$adminName = $_SESSION['admin_name'];


// ==========================================
// GET DASHBOARD COUNTS
// ==========================================


// Total Customers

$customer_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM customers"
);

$customer_data = mysqli_fetch_assoc(
    $customer_query
);

$total_customers = $customer_data['total'];


// Total Staff

$staff_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM staff"
);

$staff_data = mysqli_fetch_assoc(
    $staff_query
);

$total_staff = $staff_data['total'];


// Total Branches

$branch_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM branches"
);

$branch_data = mysqli_fetch_assoc(
    $branch_query
);

$total_branches = $branch_data['total'];


// Total Services

$service_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM services"
);

$service_data = mysqli_fetch_assoc(
    $service_query
);

$total_services = $service_data['total'];


// Total Appointments

$appointment_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM appointments"
);

$appointment_data = mysqli_fetch_assoc(
    $appointment_query
);

$total_appointments = $appointment_data['total'];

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
        Admin Dashboard | Haus of Beauty
    </title>


    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<!-- ==========================================
     ADMIN HEADER
=========================================== -->

<header class="admin-header">

    <div class="admin-logo">

        <h1>
            Haus of Beauty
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
                $adminName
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


<!-- ==========================================
     ADMIN DASHBOARD
=========================================== -->

<main class="admin-dashboard">

    <div class="dashboard-container">


        <h1>
            Super Admin Dashboard
        </h1>


        <p class="dashboard-intro">

            Manage Haus of Beauty's customers,
            staff, branches, services,
            appointments and payments.

        </p>


        <!-- ==========================================
             DASHBOARD CARDS
        =========================================== -->

        <div class="dashboard-cards">


            <!-- CUSTOMERS -->

            <div class="dashboard-card">

                <h3>
                    Customers
                </h3>

                <p class="dashboard-number">

                    <?php
                    echo $total_customers;
                    ?>

                </p>

                <a href="customer.php">

                    Manage Customers

                </a>

            </div>


            <!-- STAFF -->

            <div class="dashboard-card">

                <h3>
                    Staff
                </h3>

                <p class="dashboard-number">

                    <?php
                    echo $total_staff;
                    ?>

                </p>

                <a href="staff.php">

                    Manage Staff

                </a>

            </div>


            <!-- BRANCHES -->

            <div class="dashboard-card">

                <h3>
                    Branches
                </h3>

                <p class="dashboard-number">

                    <?php
                    echo $total_branches;
                    ?>

                </p>

                <a href="branches.php">

                    Manage Branches

                </a>

            </div>


            <!-- SERVICES -->

            <div class="dashboard-card">

                <h3>
                    Services
                </h3>

                <p class="dashboard-number">

                    <?php
                    echo $total_services;
                    ?>

                </p>

                <a href="services.php">

                    Manage Services

                </a>

            </div>


            <!-- APPOINTMENTS -->

            <div class="dashboard-card">

                <h3>
                    Appointments
                </h3>

                <p class="dashboard-number">

                    <?php
                    echo $total_appointments;
                    ?>

                </p>

                <a href="appointments.php">

                    Manage Appointments

                </a>

            </div>


            <!-- PAYMENTS -->

            <div class="dashboard-card">

                <h3>
                    Payments
                </h3>

                <p class="dashboard-number">

                    View

                </p>

                <a href="payments.php">

                    Manage Payments

                </a>

            </div>


        </div>


    </div>

</main>


</body>

</html>