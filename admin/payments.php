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
// UPDATE PAYMENT STATUS
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $payment_id = intval($_POST['payment_id']);
    $payment_status = $_POST['payment_status'];


    // Allowed payment statuses

    $allowed_statuses = [
        "Pending",
        "Paid"
    ];


    if (
        $payment_id <= 0 ||
        !in_array($payment_status, $allowed_statuses)
    ) {

        $message =
            "Invalid payment information.";

        $message_type = "error";

    } else {


        // ==========================================
        // UPDATE PAYMENT
        // ==========================================

        $sql =
            "UPDATE payments
             SET payment_status = ?
             WHERE payment_id = ?";


        $stmt = mysqli_prepare(
            $conn,
            $sql
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $payment_status,
                $payment_id
            );


            if (
                mysqli_stmt_execute($stmt)
            ) {

                $message =
                    "Payment status updated successfully.";

                $message_type =
                    "success";

            } else {

                $message =
                    "Unable to update payment status.";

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
// GET ALL PAYMENTS
// ==========================================

$sql =
    "SELECT

        payments.payment_id,

        payments.amount,

        payments.payment_method,

        payments.payment_status,

        payments.payment_date,

        appointments.appointment_id,

        appointments.appointment_date,

        appointments.appointment_time,

        customers.first_name AS customer_first_name,

        customers.last_name AS customer_last_name,

        customers.phone AS customer_phone,

        customers.email AS customer_email,

        services.service_name

     FROM payments


     JOIN appointments

        ON payments.appointment_id =
           appointments.appointment_id


     JOIN customers

        ON appointments.customer_id =
           customers.customer_id


     JOIN services

        ON appointments.service_id =
           services.service_id


     ORDER BY
        payments.payment_date DESC";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Error loading payments: " .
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
        Payments | Haus of Beauty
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
            Payment Management
        </h1>


        <p>
            View and manage customer payments
            for salon appointments.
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
             PAYMENTS TABLE
        =========================================== -->

        <div class="admin-table-card">


            <h2>
                All Customer Payments
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                Payment ID
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Contact
                            </th>

                            <th>
                                Appointment
                            </th>

                            <th>
                                Service
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Payment Method
                            </th>

                            <th>
                                Payment Date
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
                            $payment =
                            mysqli_fetch_assoc(
                                $result
                            )
                        ):

                    ?>


                        <tr>


                            <!-- PAYMENT ID -->

                            <td>

                                #

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'payment_id'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- CUSTOMER -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'customer_first_name'
                                    ]
                                );

                                ?>

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'customer_last_name'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- CONTACT -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'customer_phone'
                                    ]
                                );

                                ?>

                                <br>

                                <small>

                                    <?php

                                    echo htmlspecialchars(
                                        $payment[
                                            'customer_email'
                                        ]
                                    );

                                    ?>

                                </small>

                            </td>


                            <!-- APPOINTMENT -->

                            <td>

                                #

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'appointment_id'
                                    ]
                                );

                                ?>

                                <br>

                                <small>

                                    <?php

                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $payment[
                                                'appointment_date'
                                            ]
                                        )
                                    );

                                    ?>

                                </small>

                            </td>


                            <!-- SERVICE -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'service_name'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- AMOUNT -->

                            <td>

                                KSh

                                <?php

                                echo number_format(
                                    $payment[
                                        'amount'
                                    ],
                                    2
                                );

                                ?>

                            </td>


                            <!-- PAYMENT METHOD -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $payment[
                                        'payment_method'
                                    ]
                                );

                                ?>

                            </td>


                            <!-- PAYMENT DATE -->

                            <td>

                                <?php

                                echo date(
                                    "d M Y, h:i A",
                                    strtotime(
                                        $payment[
                                            'payment_date'
                                        ]
                                    )
                                );

                                ?>

                            </td>


                            <!-- PAYMENT STATUS -->

                            <td>

                                <span class="status">

                                    <?php

                                    echo htmlspecialchars(
                                        $payment[
                                            'payment_status'
                                        ]
                                    );

                                    ?>

                                </span>

                            </td>


                            <!-- UPDATE STATUS -->

                            <td>


                                <form
                                    action="payments.php"
                                    method="POST"
                                >


                                    <input
                                        type="hidden"
                                        name="payment_id"
                                        value="<?php

                                        echo $payment[
                                            'payment_id'
                                        ];

                                        ?>"
                                    >


                                    <select
                                        name="payment_status"
                                        required
                                    >


                                        <option
                                            value="Pending"

                                            <?php

                                            if (
                                                $payment[
                                                    'payment_status'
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
                                            value="Paid"

                                            <?php

                                            if (
                                                $payment[
                                                    'payment_status'
                                                ] ==
                                                'Paid'
                                            ) {

                                                echo 'selected';

                                            }

                                            ?>
                                        >

                                            Paid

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

                                No payments
                                have been recorded yet.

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