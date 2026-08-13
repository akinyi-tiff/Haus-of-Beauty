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


$adminName = $_SESSION['admin_name'];

$message = "";
$message_type = "";


// ==========================================
// ADD NEW SERVICE
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $service_name = trim($_POST['service_name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);


    // Check required fields

    if (
        empty($service_name) ||
        $price < 0
    ) {

        $message =
            "Please enter a valid service name and price.";

        $message_type = "error";

    } else {


        // Insert service

        $sql = "INSERT INTO services
                (
                    service_name,
                    description,
                    price
                )
                VALUES (?, ?, ?)";


        $stmt = mysqli_prepare(
            $conn,
            $sql
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssid",
                $service_name,
                $description,
                $price
            );


            if (mysqli_stmt_execute($stmt)) {

                $message =
                    "Service added successfully.";

                $message_type = "success";

            } else {

                $message =
                    "Unable to add service.";

                $message_type = "error";

            }


            mysqli_stmt_close($stmt);


        } else {

            $message =
                "Database error: " .
                mysqli_error($conn);

            $message_type = "error";

        }

    }

}


// ==========================================
// DELETE SERVICE
// ==========================================

if (isset($_GET['delete'])) {

    $service_id =
        intval($_GET['delete']);


    $delete_sql =
        "DELETE FROM services
         WHERE service_id = ?";


    $stmt = mysqli_prepare(
        $conn,
        $delete_sql
    );


    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $service_id
        );


        if (mysqli_stmt_execute($stmt)) {

            header(
                "Location: services.php?deleted=1"
            );

            exit();

        }

    }

}


// ==========================================
// DELETE SUCCESS MESSAGE
// ==========================================

if (isset($_GET['deleted'])) {

    $message =
        "Service deleted successfully.";

    $message_type = "success";

}


// ==========================================
// GET ALL SERVICES
// ==========================================
    $service_sql =
    "SELECT
        service_id,
        service_name,
        description,
        price
     FROM services
     ORDER BY service_name ASC";

$service_result = mysqli_query(
    $conn,
    $service_sql
);

if (!$service_result) {

    die(
        "Error loading services: " .
        mysqli_error($conn)
    );

}

$service_result = mysqli_query(
    $conn,
    $service_sql
);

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
        Manage Services | Haus of Beauty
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
     ADMIN NAVIGATION
=========================================== -->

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

    <a href="appointments.php">
        Appointments
    </a>

    <a href="payments.php">
        Payments
    </a>

</nav>


<!-- ==========================================
     MAIN CONTENT
=========================================== -->

<main class="admin-page">

    <div class="admin-container">


        <h1>
            Service Management
        </h1>


        <p>
            Add and manage the hair services
            offered by Haus of Beauty.
        </p>


        <!-- ==========================================
             SUCCESS / ERROR MESSAGE
        =========================================== -->

        <?php if (!empty($message)): ?>

            <div
                class="<?php echo $message_type; ?>-message"
            >

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php endif; ?>


        <!-- ==========================================
             ADD SERVICE FORM
        =========================================== -->

        <div class="admin-form-card">


            <h2>
                Add New Service
            </h2>


            <form
                action="services.php"
                method="POST"
            >


                <!-- SERVICE NAME -->

                <div class="form-group">

                    <label for="service_name">

                        Service Name *

                    </label>


                    <input
                        type="text"
                        id="service_name"
                        name="service_name"
                        placeholder="e.g. Braiding"
                        required
                    >

                </div>


                <!-- DESCRIPTION -->

                <div class="form-group">

                    <label for="description">

                        Description

                    </label>


                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Describe the service..."
                    ></textarea>

                </div>

                <!-- PRICE -->

                <div class="form-group">

                    <label for="price">

                        Price (KSh) *

                    </label>


                    <input
                        type="number"
                        id="price"
                        name="price"
                        placeholder="e.g. 2500"
                        min="0"
                        step="0.01"
                        required
                    >

                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="btn"
                >

                    Add Service

                </button>


            </form>


        </div>


        <!-- ==========================================
             SERVICE LIST
        =========================================== -->

        <div class="admin-table-card">


            <h2>
                Current Hair Services
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Service
                            </th>

                            <th>
                                Description
                            </th>

                            <th>
                                Price
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        $service_result &&
                        mysqli_num_rows(
                            $service_result
                        ) > 0
                    ):

                        while (
                            $service =
                            mysqli_fetch_assoc(
                                $service_result
                            )
                        ):

                    ?>


                        <tr>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $service[
                                        'service_id'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $service[
                                        'service_name'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $service[
                                        'description'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                KSh

                                <?php

                                echo number_format(
                                    $service[
                                        'price'
                                    ],
                                    2
                                );

                                ?>

                            </td>


                            <td>


                                <a
                                    href="services.php?delete=<?php

                                    echo $service[
                                        'service_id'
                                    ];

                                    ?>"
                                    class="delete-btn"
                                    onclick="return confirm(
                                        'Are you sure you want to delete this service?'
                                    );"
                                >

                                    Delete

                                </a>


                            </td>


                        </tr>


                    <?php

                        endwhile;

                    else:

                    ?>


                        <tr>

                            <td
                                colspan="6"
                            >

                                No services
                                have been added yet.

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>


                </table>


            </div>


        </div>


    </div>

</main>


</body>

</html>