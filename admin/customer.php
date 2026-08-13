<?php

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
// DELETE CUSTOMER
// ==========================================

if (isset($_GET['delete'])) {

    $customer_id = intval($_GET['delete']);

    $delete_sql = "DELETE FROM customers WHERE customer_id = ?";

    $delete_stmt = mysqli_prepare($conn, $delete_sql);

    if ($delete_stmt) {

        mysqli_stmt_bind_param(
            $delete_stmt,
            "i",
            $customer_id
        );

        mysqli_stmt_execute($delete_stmt);

        mysqli_stmt_close($delete_stmt);

    }

    header("Location: customer.php");
    exit();

}


// ==========================================
// GET ALL CUSTOMERS
// ==========================================

$sql = "SELECT
            customer_id,
            first_name,
            last_name,
            phone,
            email,
            created_at

        FROM customers

        ORDER BY created_at DESC";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die(
        "Error loading customers: "
        . mysqli_error($conn)
    );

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
        Customers | Haus of Beauty Admin
    </title>


    <!-- ADMIN CSS -->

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

    <h1>
        Haus of Beauty
    </h1>

    <p>
        Administration Portal
    </p>

</header>



<!-- ==========================================
     ADMIN NAVIGATION
=========================================== -->

<nav class="admin-nav">

    <ul>

        <li>
            <a href="dashboard.php">
                Dashboard
            </a>
        </li>


        <li>
            <a href="customer.php">
                Customers
            </a>
        </li>


        <li>
            <a href="staff.php">
                Staff
            </a>
        </li>


        <li>
            <a href="branches.php">
                Branches
            </a>
        </li>


        <li>
            <a href="services.php">
                Services
            </a>
        </li>


        <li>
            <a href="stylist_services.php">
                Stylist Services
            </a>
        </li>


        <li>
            <a href="appointments.php">
                Appointments
            </a>
        </li>


        <li>
            <a href="payments.php">
                Payments
            </a>
        </li>


        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>

    </ul>

</nav>



<!-- ==========================================
     MAIN CONTENT
=========================================== -->

<main class="admin-page">

    <div class="admin-container">


        <h1>
            Customer Management
        </h1>


        <p>
            View and manage customers registered
            with Haus of Beauty.
        </p>



        <!-- ==========================================
             CUSTOMER TABLE
        =========================================== -->

        <div class="admin-table-card">


            <h2>
                Registered Customers
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                Customer ID
                            </th>

                            <th>
                                First Name
                            </th>

                            <th>
                                Last Name
                            </th>

                            <th>
                                Phone
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Registered On
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php

                    if (
                        mysqli_num_rows($result)
                        > 0
                    ) {

                        while (
                            $customer =
                            mysqli_fetch_assoc($result)
                        ) {

                    ?>


                        <tr>


                            <!-- CUSTOMER ID -->

                            <td>

                                #<?php

                                echo htmlspecialchars(
                                    $customer['customer_id']
                                );

                                ?>

                            </td>



                            <!-- FIRST NAME -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $customer['first_name']
                                );

                                ?>

                            </td>



                            <!-- LAST NAME -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $customer['last_name']
                                );

                                ?>

                            </td>



                            <!-- PHONE -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $customer['phone']
                                );

                                ?>

                            </td>



                            <!-- EMAIL -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $customer['email']
                                );

                                ?>

                            </td>



                            <!-- REGISTRATION DATE -->

                            <td>

                                <?php

                                echo date(
                                    "d M Y",
                                    strtotime(
                                        $customer['created_at']
                                    )
                                );

                                ?>

                            </td>



                            <!-- ACTION -->

                            <td>

                                <a
                                    href="customer.php?delete=<?php echo $customer['customer_id']; ?>"
                                    class="delete-link"
                                >

                                    Delete

                                </a>

                            </td>


                        </tr>


                    <?php

                        }

                    } else {

                    ?>


                        <tr>

                            <td
                                colspan="7"
                                style="text-align: center;"
                            >

                                No customers have registered yet.

                            </td>

                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>


                </table>


            </div>


        </div>


    </div>

</main>



<!-- ==========================================
     ADMIN FOOTER
=========================================== -->

<footer class="admin-footer">

    <p>

        &copy;

        <?php echo date("Y"); ?>

        Haus of Beauty |

        Administration Portal

    </p>

</footer>



<!-- ADMIN JAVASCRIPT -->

<script src="script.js"></script>


</body>

</html>