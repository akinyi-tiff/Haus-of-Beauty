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
// UPDATE APPOINTMENT STATUS
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $appointment_id = intval($_POST['appointment_id']);
    $booking_status = $_POST['booking_status'];


    // Allowed statuses

    $allowed_statuses = [
        "Pending",
        "Confirmed",
        "Completed",
        "Cancelled"
    ];


    if (
        $appointment_id <= 0 ||
        !in_array($booking_status, $allowed_statuses)
    ) {

        $message =
            "Invalid appointment status.";

        $message_type = "error";

    } else {


        // Update appointment status

        $sql =
            "UPDATE appointments
             SET booking_status = ?
             WHERE appointment_id = ?";


        $stmt = mysqli_prepare(
            $conn,
            $sql
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $booking_status,
                $appointment_id
            );


            if (
                mysqli_stmt_execute($stmt)
            ) {

                $message =
                    "Appointment status updated successfully.";

                $message_type =
                    "success";

            } else {

                $message =
                    "Unable to update appointment status.";

                $message_type =
                    "error";

            }


            mysqli_stmt_close($stmt);

        } else {

            $message =
                "Database error: " .
                mysqli_error($conn);

            $message_type =
                "error";

        }

    }

}


// ==========================================
// GET ALL APPOINTMENTS
// ==========================================

$sql =
    "SELECT

        appointments.appointment_id,

        appointments.appointment_date,

        appointments.appointment_time,

        appointments.booking_status,

        customers.first_name AS customer_first_name,

        customers.last_name AS customer_last_name,

        customers.phone AS customer_phone,

        customers.email AS customer_email,

        staff.first_name AS staff_first_name,

        staff.last_name AS staff_last_name,

        services.service_name,

        services.price,

        branches.branch_name,

        branches.location

     FROM appointments


     JOIN customers

        ON appointments.customer_id =
           customers.customer_id


     JOIN staff

        ON appointments.staff_id =
           staff.staff_id


     JOIN services

        ON appointments.service_id =
           services.service_id


     JOIN branches

        ON staff.branch_id =
           branches.branch_id


     ORDER BY
        appointments.appointment_date ASC,
        appointments.appointment_time ASC";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Error loading appointments: " .
        mysqli_error($conn)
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
        Manage Appointments | Haus of Beauty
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


<!-- ==========================================
     MAIN CONTENT
=========================================== -->

<main class="admin-page">

    <div class="admin-container">


        <h1>
            Appointment Management
        </h1>


        <p>
            View and manage all customer
            appointments at Haus of Beauty.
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
             APPOINTMENTS TABLE
        =========================================== -->

        <div class="admin-table-card">


            <h2>
                All Customer Appointments
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Contact
                            </th>

                            <th>
                                Service
                            </th>

                            <th>
                                Hairstylist
                            </th>

                            <th>
                                Branch
                            </th>

                            <th>
                                Date
                            </th>

                            <th>
                                Time
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        mysqli_num_rows(
                            $result
                        ) > 0
                    ):

                        while (
                            $appointment =
                            mysqli_fetch_assoc(
                                $result
                            )
                        ):

                    ?>


                        <tr>


                            <!-- APPOINTMENT ID -->

                            <td>

                                #

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'appointment_id'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- CUSTOMER -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'customer_first_name'
                                    ]
                                );

                                ?>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'customer_last_name'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- CUSTOMER CONTACT -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'customer_phone'
                                    ]
                                );

                                ?>

                                <br>

                                <small>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment[
                                            'customer_email'
                                        ]
                                    );

                                    ?>

                                </small>

                            </td>


                            <!-- SERVICE -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'service_name'
                                    ]
                                );

                                ?>

                                <br>

                                <small>


                            

                                </small>

                            </td>


                            <!-- HAIRSTYLIST -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'staff_first_name'
                                    ]
                                );

                                ?>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'staff_last_name'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- BRANCH -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $appointment[
                                        'branch_name'
                                    ]
                                );

                                ?>

                                <br>

                                <small>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment[
                                            'location'
                                        ]
                                    );

                                    ?>

                                </small>

                            </td>


                            <!-- DATE -->

                            <td>

                                <?php

                                echo date(
                                    "d M Y",
                                    strtotime(
                                        $appointment[
                                            'appointment_date'
                                        ]
                                    )
                                );

                                ?>

                            </td>


                            <!-- TIME -->

                            <td>

                                <?php

                                echo date(
                                    "h:i A",
                                    strtotime(
                                        $appointment[
                                            'appointment_time'
                                        ]
                                    )
                                );

                                ?>

                            </td>


                            <!-- CURRENT STATUS -->

                            <td>

                                <span class="status">

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment[
                                            'booking_status'
                                        ]
                                    );

                                    ?>

                                </span>

                            </td>


                            <!-- UPDATE STATUS -->

                            <td>


                                <form
                                    action="appointments.php"
                                    method="POST"
                                >


                                    <input
                                        type="hidden"
                                        name="appointment_id"
                                        value="<?php

                                        echo $appointment[
                                            'appointment_id'
                                        ];

                                        ?>"
                                    >


                                    <select
                                        name="booking_status"
                                        required
                                    >


                                        <option
                                            value="Pending"

                                            <?php

                                            if (
                                                $appointment[
                                                    'booking_status'
                                                ] ==
                                                'Pending'
                                            ) {

                                                echo 'selected';

                                            }

                                            ?>
                                        >

                                            Pending

                                        </option>


                                        <option
                                            value="Confirmed"

                                            <?php

                                            if (
                                                $appointment[
                                                    'booking_status'
                                                ] ==
                                                'Confirmed'
                                            ) {

                                                echo 'selected';

                                            }

                                            ?>
                                        >

                                            Confirmed

                                        </option>


                                        <option
                                            value="Completed"

                                            <?php

                                            if (
                                                $appointment[
                                                    'booking_status'
                                                ] ==
                                                'Completed'
                                            ) {

                                                echo 'selected';

                                            }

                                            ?>
                                        >

                                            Completed

                                        </option>


                                        <option
                                            value="Cancelled"

                                            <?php

                                            if (
                                                $appointment[
                                                    'booking_status'
                                                ] ==
                                                'Cancelled'
                                            ) {

                                                echo 'selected';

                                            }

                                            ?>
                                        >

                                            Cancelled

                                        </option>


                                    </select>


                                    <button
                                        type="submit"
                                        class="btn"
                                    >

                                        Update

                                    </button>


                                </form>


                            </td>


                        </tr>


                    <?php

                        endwhile;

                    else:

                    ?>


                        <tr>

                            <td
                                colspan="10"
                            >

                                No appointments
                                have been made yet.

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