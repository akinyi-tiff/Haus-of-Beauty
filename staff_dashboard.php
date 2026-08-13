<?php

session_start();

include 'db.php';


// ==========================================
// CHECK IF STAFF IS LOGGED IN
// ==========================================

if (!isset($_SESSION['staff_id'])) {

    header("Location: staff_login.php");

    exit();

}


$staff_id = $_SESSION['staff_id'];

$staff_name = $_SESSION['staff_name'];


// ==========================================
// UPDATE APPOINTMENT STATUS
// ==========================================

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $appointment_id = intval(
        $_POST['appointment_id'] ?? 0
    );

    $booking_status = $_POST['booking_status'] ?? "";


    // Allowed appointment statuses

    $allowed_statuses = [
        "Pending",
        "Confirmed",
        "Completed",
        "Cancelled"
    ];


    if (
        $appointment_id > 0 &&
        in_array(
            $booking_status,
            $allowed_statuses
        )
    ) {

        // Update only appointments
        // belonging to the logged-in staff member

        $update_sql = "UPDATE appointments
                       SET booking_status = ?
                       WHERE appointment_id = ?
                       AND staff_id = ?";


        $update_stmt = mysqli_prepare(
            $conn,
            $update_sql
        );


        if ($update_stmt) {

            mysqli_stmt_bind_param(
                $update_stmt,
                "sii",
                $booking_status,
                $appointment_id,
                $staff_id
            );


            if (
                mysqli_stmt_execute(
                    $update_stmt
                )
            ) {

                $message =
                    "Appointment status updated successfully.";

                $message_type = "success";

            } else {

                $message =
                    "Unable to update appointment.";

                $message_type = "error";

            }


            mysqli_stmt_close(
                $update_stmt
            );

        }

    }

}


// ==========================================
// GET APPOINTMENTS ASSIGNED TO STAFF
// ==========================================

$sql = "SELECT

            appointments.appointment_id,
            appointments.appointment_date,
            appointments.appointment_time,
            appointments.booking_status,

            customers.first_name AS customer_first_name,
            customers.last_name AS customer_last_name,
            customers.phone AS customer_phone,
            customers.email AS customer_email,

            services.service_name,
            services.price,

            branches.branch_name,
            branches.location

        FROM appointments

        INNER JOIN customers
        ON appointments.customer_id =
           customers.customer_id

        INNER JOIN services
        ON appointments.service_id =
           services.service_id

        LEFT JOIN staff
        ON appointments.staff_id =
           staff.staff_id

        LEFT JOIN branches
        ON staff.branch_id =
           branches.branch_id

        WHERE appointments.staff_id = ?

        ORDER BY
            appointments.appointment_date ASC,
            appointments.appointment_time ASC";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $staff_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result(
    $stmt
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
        Staff Dashboard | Haus of Beauty
    </title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body class="staff-page">


<!-- ==========================================
     STAFF HEADER
=========================================== -->

<header class="staff-header">

    <div class="staff-brand">

        <div class="staff-brand-icon">
            HB
        </div>

        <div>

            <h1>
                Haus of Beauty
            </h1>

            <span>
                Staff Portal
            </span>

        </div>

    </div>


    <div class="staff-header-right">

        <div class="staff-welcome">

            <span>
                Welcome back,
            </span>

            <strong>

                <?php

                echo htmlspecialchars(
                    $staff_name
                );

                ?>

            </strong>

        </div>


        <a
            href="staff_logout.php"
            class="staff-logout"
        >

            Logout

        </a>

    </div>

</header>



<!-- ==========================================
     STAFF DASHBOARD
=========================================== -->

<main class="staff-main">

    <div class="staff-container">


        <!-- PAGE INTRO -->

        <div class="staff-page-intro">

            <div>

                <p class="staff-eyebrow">
                    HAUS OF BEAUTY
                </p>

                <h2>
                    Staff Dashboard
                </h2>

                <p class="staff-description">

                    Manage and keep track of your
                    assigned client appointments.

                </p>

            </div>

        </div>



        <!-- STAFF INFORMATION CARD -->

        <div class="staff-profile-card">

            <div class="staff-profile-icon">
                <?php
                echo strtoupper(
                    substr(
                        $staff_name,
                        0,
                        1
                    )
                );
                ?>
            </div>


            <div class="staff-profile-details">

                <span>
                    Logged in as
                </span>

                <h3>

                    <?php

                    echo htmlspecialchars(
                        $staff_name
                    );

                    ?>

                </h3>

                <p>

                    <?php

                    echo htmlspecialchars(
                        $_SESSION[
                            'staff_specialization'
                        ]
                        ?? 'Hair Specialist'
                    );

                    ?>

                </p>

            </div>

        </div>



        <!-- SUCCESS / ERROR MESSAGE -->

        <?php if (!empty($message)): ?>

            <div
                class="<?php
                echo $message_type;
                ?>-message staff-message"
            >

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php endif; ?>



        <!-- APPOINTMENTS SECTION -->

        <section class="staff-appointments-section">


            <div class="section-heading">

                <div>

                    <p class="staff-eyebrow">
                        YOUR SCHEDULE
                    </p>

                    <h2>
                        My Assigned Appointments
                    </h2>

                </div>


                <div class="appointment-count">

                    <?php

                    echo mysqli_num_rows(
                        $result
                    );

                    ?>

                    Appointments

                </div>

            </div>



            <?php

            if (
                $result &&
                mysqli_num_rows($result) > 0
            ):

            ?>


                <div class="staff-appointments-grid">


                <?php

                while (
                    $appointment =
                    mysqli_fetch_assoc($result)
                ):

                ?>


                    <article
                        class="appointment-card"
                    >


                        <!-- CARD HEADER -->

                        <div class="appointment-card-header">

                            <div class="client-avatar">

                                <?php

                                echo strtoupper(

                                    substr(

                                        $appointment[
                                            'customer_first_name'
                                        ],

                                        0,

                                        1

                                    )

                                );

                                ?>

                            </div>


                            <div class="client-info">

                                <h3>

                                    <?php

                                    echo htmlspecialchars(

                                        $appointment[
                                            'customer_first_name'
                                        ]

                                        . " "

                                        .

                                        $appointment[
                                            'customer_last_name'
                                        ]

                                    );

                                    ?>

                                </h3>

                                <p>
                                    Client Appointment
                                </p>

                            </div>


                            <span
                                class="status-badge status-<?php

                                echo strtolower(

                                    $appointment[
                                        'booking_status'
                                    ]

                                );

                                ?>"
                            >

                                <?php

                                echo htmlspecialchars(

                                    $appointment[
                                        'booking_status'
                                    ]

                                );

                                ?>

                            </span>

                        </div>



                        <!-- APPOINTMENT DETAILS -->

                        <div class="appointment-details">


                            <div class="appointment-detail">

                                <span class="detail-icon">
                                    ✂
                                </span>

                                <div>

                                    <small>
                                        Service
                                    </small>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(

                                            $appointment[
                                                'service_name'
                                            ]

                                        );

                                        ?>

                                    </strong>

                                </div>

                            </div>



                            <div class="appointment-detail">

                                <span class="detail-icon">
                                    📅
                                </span>

                                <div>

                                    <small>
                                        Date
                                    </small>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(

                                            $appointment[
                                                'appointment_date'
                                            ]

                                        );

                                        ?>

                                    </strong>

                                </div>

                            </div>



                            <div class="appointment-detail">

                                <span class="detail-icon">
                                    🕐
                                </span>

                                <div>

                                    <small>
                                        Time
                                    </small>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(

                                            $appointment[
                                                'appointment_time'
                                            ]

                                        );

                                        ?>

                                    </strong>

                                </div>

                            </div>



                            <div class="appointment-detail">

                                <span class="detail-icon">
                                    📍
                                </span>

                                <div>

                                    <small>
                                        Branch
                                    </small>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(

                                            $appointment[
                                                'branch_name'
                                            ]

                                            ??

                                            'N/A'

                                        );

                                        ?>

                                    </strong>

                                </div>

                            </div>


                        </div>



                        <!-- CUSTOMER CONTACT -->

                        <div class="customer-contact">

                            <p>
                                Client Contact
                            </p>

                            <span>

                                <?php

                                echo htmlspecialchars(

                                    $appointment[
                                        'customer_phone'
                                    ]

                                );

                                ?>

                            </span>

                            <span>

                                <?php

                                echo htmlspecialchars(

                                    $appointment[
                                        'customer_email'
                                    ]

                                );

                                ?>

                            </span>

                        </div>



                        <!-- UPDATE STATUS -->

                        <div class="appointment-action">

                            <form
                                method="POST"
                                action="staff_dashboard.php"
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


                                <label>
                                    Update Appointment Status
                                </label>


                                <div class="status-update-row">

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
                                                ]

                                                ===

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
                                                ]

                                                ===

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
                                                ]

                                                ===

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
                                                ]

                                                ===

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
                                        class="staff-update-btn"
                                    >

                                        Update Status

                                    </button>

                                </div>

                            </form>

                        </div>


                    </article>


                <?php

                endwhile;

                ?>


                </div>


            <?php else: ?>


                <!-- EMPTY STATE -->

                <div class="staff-empty-state">

                    <div class="empty-icon">
                        ✂
                    </div>

                    <h3>
                        No Appointments Yet
                    </h3>

                    <p>

                        You currently have no appointments
                        assigned to you. New appointments
                        will appear here when customers
                        book your services.

                    </p>

                </div>


            <?php endif; ?>


        </section>


    </div>

</main>


</body>

</html>