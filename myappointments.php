<?php

session_start();
include 'db.php';


// ==========================================
// CHECK IF CUSTOMER IS LOGGED IN
// ==========================================

if (!isset($_SESSION['customer_id'])) {

    header("Location: login.php");
    exit();

}

$customer_id = $_SESSION['customer_id'];


// ==========================================
// GET CUSTOMER APPOINTMENTS
// ==========================================

$sql = "SELECT
            appointments.appointment_id,
            services.service_name,
            CONCAT(staff.first_name, ' ', staff.last_name) AS stylist,
            branches.branch_name,
            branches.location,
            appointments.appointment_date,
            appointments.appointment_time,
            appointments.booking_status

        FROM appointments

        JOIN services
            ON appointments.service_id = services.service_id

        JOIN staff
            ON appointments.staff_id = staff.staff_id

        JOIN branches
            ON staff.branch_id = branches.branch_id

        WHERE appointments.customer_id = ?

        ORDER BY appointments.appointment_date ASC,
                 appointments.appointment_time ASC";


$stmt = mysqli_prepare($conn, $sql);


if ($stmt) {

    mysqli_stmt_bind_param($stmt, "i", $customer_id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    die("Error loading appointments: " . mysqli_error($conn));

}


include 'header.php';

?>


<section class="page-banner">

    <div class="container">

        <h1>My Appointments</h1>

        <p>
            View and manage your upcoming salon appointments.
        </p>

    </div>

</section>


<section class="appointments-section">

    <div class="container">

        <h2>Your Appointment History</h2>


        <div class="table-responsive">

            <table class="appointments-table">


                <thead>

                    <tr>

                        <th>Appointment ID</th>

                        <th>Service</th>

                        <th>Stylist</th>

                        <th>Branch</th>

                        <th>Date</th>

                        <th>Time</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                ?>


                    <tr>


                        <!-- Appointment ID -->

                        <td>

                            #<?php

                            echo htmlspecialchars(
                                $row['appointment_id']
                            );

                            ?>

                        </td>


                        <!-- Service -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['service_name']
                            );

                            ?>

                        </td>


                        <!-- Stylist -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['stylist']
                            );

                            ?>

                        </td>


                        <!-- Branch -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['branch_name']
                            );

                            ?>

                            <br>

                            <small>

                                <?php

                                echo htmlspecialchars(
                                    $row['location']
                                );

                                ?>

                            </small>

                        </td>


                        <!-- Date -->

                        <td>

                            <?php

                            echo date(
                                "d M Y",
                                strtotime(
                                    $row['appointment_date']
                                )
                            );

                            ?>

                        </td>


                        <!-- Time -->

                        <td>

                            <?php

                            echo date(
                                "h:i A",
                                strtotime(
                                    $row['appointment_time']
                                )
                            );

                            ?>

                        </td>


                        <!-- Booking Status -->

                        <td>

                            <span class="status">

                                <?php

                                echo htmlspecialchars(
                                    $row['booking_status']
                                );

                                ?>

                            </span>

                        </td>


                    </tr>


                <?php

                    }

                } else {

                ?>


                    <tr>

                        <td colspan="7">

                            No appointments found.

                        </td>

                    </tr>


                <?php

                }

                ?>


                </tbody>


            </table>

        </div>

    </div>

</section>


<?php include 'footer.php'; ?>