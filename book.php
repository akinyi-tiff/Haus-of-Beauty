<?php

session_start();
include 'db.php';

// Make sure the customer is logged in
if (!isset($_SESSION['customer_id'])) {

    header("Location: login.php");
    exit();

}

$customer_id = $_SESSION['customer_id'];

$message = "";
$message_type = "";


// ==========================================
// HANDLE APPOINTMENT BOOKING
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $service_id = $_POST['service_id'];
    $staff_id = $_POST['staff_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    // Default booking status
    $booking_status = "Pending";


    // Insert appointment
    $sql = "INSERT INTO appointments
            (customer_id, staff_id, service_id, appointment_date, appointment_time, booking_status)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);


    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "iiisss",
            $customer_id,
            $staff_id,
            $service_id,
            $appointment_date,
            $appointment_time,
            $booking_status
        );


        if (mysqli_stmt_execute($stmt)) {

            $message = "Appointment booked successfully!";
            $message_type = "success";

        } else {

            $message = "Unable to book appointment. Please try again.";
            $message_type = "error";

        }


        mysqli_stmt_close($stmt);

    } else {

        $message = "Something went wrong. Please try again.";
        $message_type = "error";

    }

}


// ==========================================
// GET ALL BRANCHES
// ==========================================

$branches_sql = "SELECT branch_id, branch_name, location
                 FROM branches
                 ORDER BY branch_name ASC";

$branches_result = mysqli_query($conn, $branches_sql);


// ==========================================
// GET ALL SERVICES
// ==========================================

$services_sql = "SELECT service_id, service_name, description,price
                 FROM services
                 ORDER BY service_name ASC";

$services_result = mysqli_query($conn, $services_sql);


// ==========================================
// GET ALL STAFF
// ==========================================

$staff_sql = "SELECT staff_id, first_name, last_name, specialization, branch_id
              FROM staff
              ORDER BY first_name ASC";

$staff_result = mysqli_query($conn, $staff_sql);


// Create an array of staff grouped by branch
$staff_by_branch = [];

if ($staff_result && mysqli_num_rows($staff_result) > 0) {

    while ($staff = mysqli_fetch_assoc($staff_result)) {

        $staff_by_branch[$staff['branch_id']][] = $staff;

    }

}

?>

<?php include 'header.php'; ?>


<section class="page-banner">

    <div class="container">

        <h1>Book an Appointment</h1>

        <p>
            Schedule your next visit with Haus of Beauty
        </p>

    </div>

</section>


<section class="booking-section">

    <div class="container">

        <div class="booking-card">


            <!-- SUCCESS OR ERROR MESSAGE -->

            <?php if ($message != ""): ?>

                <div class="<?php echo $message_type; ?>-message">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <h2>Appointment Booking Form</h2>


            <form method="POST" action="book.php">


                <!-- ==========================================
                     BRANCH
                =========================================== -->

                <div class="form-group">

                    <label for="branch_id">
                        Select Haus of Beauty Branch
                    </label>


                    <select
                        name="branch_id"
                        id="branch_id"
                        required
                    >

                        <option value="">
                            Choose a Branch
                        </option>


                        <?php

                        if ($branches_result && mysqli_num_rows($branches_result) > 0):

                            while ($branch = mysqli_fetch_assoc($branches_result)):

                        ?>

                            <option
                                value="<?php echo $branch['branch_id']; ?>"
                            >

                                <?php echo htmlspecialchars($branch['branch_name']); ?>

                                -

                                <?php echo htmlspecialchars($branch['location']); ?>

                            </option>


                        <?php

                            endwhile;

                        else:

                        ?>

                            <option value="">
                                No branches available
                            </option>

                        <?php endif; ?>

                    </select>

                </div>


                <!-- ==========================================
                     SERVICE
                =========================================== -->

                <div class="form-group">

                    <label for="service_id">
                        Select Service
                    </label>


                    <select
                        name="service_id"
                        id="service_id"
                        required
                    >

                        <option value="">
                            Choose a Service
                        </option>


                        <?php

                        if ($services_result && mysqli_num_rows($services_result) > 0):

                            while ($service = mysqli_fetch_assoc($services_result)):

                        ?>

                            <option
                                value="<?php echo $service['service_id']; ?>"
                            >

                                <?php echo htmlspecialchars($service['service_name']); ?>

                            </option>


                        <?php

                            endwhile;

                        else:

                        ?>

                            <option value="">
                                No services available
                            </option>

                        <?php endif; ?>

                    </select>

                </div>


                <!-- ==========================================
                     STYLIST
                =========================================== -->

                <div class="form-group">

                    <label for="staff_id">
                        Select Hairstylist
                    </label>


                    <select
                        name="staff_id"
                        id="staff_id"
                        required
                        disabled
                    >

                        <option value="">
                            Select a branch first
                        </option>

                    </select>

                </div>


                <!-- ==========================================
                     DATE
                =========================================== -->

                <div class="form-group">

                    <label for="appointment_date">
                        Appointment Date
                    </label>


                    <input
                        type="date"
                        name="appointment_date"
                        id="appointment_date"
                        min="<?php echo date('Y-m-d'); ?>"
                        required
                    >

                </div>


                <!-- ==========================================
                     TIME
                =========================================== -->

                <div class="form-group">

                    <label for="appointment_time">
                        Appointment Time
                    </label>


                    <input
                        type="time"
                        name="appointment_time"
                        id="appointment_time"
                        required
                    >

                </div>


                <!-- ==========================================
                     SUBMIT
                =========================================== -->

                <button
                    type="submit"
                    class="btn"
                >

                    Book Appointment

                </button>


            </form>


        </div>

    </div>

</section>


<!-- ==========================================
     STAFF FILTERING JAVASCRIPT
=========================================== -->

<script>

    // Store staff grouped according to branch
    const staffByBranch = <?php echo json_encode($staff_by_branch); ?>;


    // Get the branch and staff dropdowns
    const branchSelect = document.getElementById("branch_id");

    const staffSelect = document.getElementById("staff_id");


    // When the customer selects a branch
    branchSelect.addEventListener("change", function () {

        const selectedBranch = this.value;


        // Clear the current stylist options
        staffSelect.innerHTML = "";


        // If no branch has been selected
        if (!selectedBranch) {

            const option = document.createElement("option");

            option.value = "";

            option.textContent = "Select a branch first";

            staffSelect.appendChild(option);

            staffSelect.disabled = true;

            return;

        }


        // Get stylists belonging to the selected branch
        const staffMembers = staffByBranch[selectedBranch] || [];


        // If there are no stylists
        if (staffMembers.length === 0) {

            const option = document.createElement("option");

            option.value = "";

            option.textContent = "No stylists available at this branch";

            staffSelect.appendChild(option);

            staffSelect.disabled = true;

            return;

        }


        // Add default option
        const defaultOption = document.createElement("option");

        defaultOption.value = "";

        defaultOption.textContent = "Choose a Hairstylist";

        staffSelect.appendChild(defaultOption);


        // Add stylists from selected branch
        staffMembers.forEach(function (staff) {

            const option = document.createElement("option");

            option.value = staff.staff_id;

            option.textContent =
                staff.first_name +
                " " +
                staff.last_name +
                " - " +
                staff.specialization;

            staffSelect.appendChild(option);

        });


        // Enable stylist dropdown
        staffSelect.disabled = false;

    });

</script>


<?php include 'footer.php'; ?>