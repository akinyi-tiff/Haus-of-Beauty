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
// ADMIN INFORMATION
// ==========================================

$adminName = $_SESSION['admin_name'];

$message = "";
$message_type = "";


// ==========================================
// ADD NEW STAFF MEMBER
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);
$specialization = trim($_POST['specialization']);
$phone = trim($_POST['phone']);

$email = trim($_POST['email']);
$password = $_POST['password'];

$branch_id = $_POST['branch_id'];


    // Check required fields

    if (
    empty($first_name) ||
    empty($last_name) ||
    empty($email) ||
    empty($password) ||
    empty($branch_id)
) {

        $message = "Please fill in all required fields.";
        $message_type = "error";

    } else {

    // Hash the staff password
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

        // Insert staff member

        $sql = "INSERT INTO staff
        (
            first_name,
            last_name,
            specialization,
            phone,
            email,
            password,
            branch_id
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare(
            $conn,
            $sql
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $first_name,
    $last_name,
    $specialization,
    $phone,
    $email,
    $hashed_password,
    $branch_id
);


            if (mysqli_stmt_execute($stmt)) {

                $message =
                    "Staff member added successfully.";

                $message_type = "success";

            } else {

                $message =
                    "Unable to add staff member.";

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
// DELETE STAFF MEMBER
// ==========================================

if (isset($_GET['delete'])) {

    $staff_id = intval($_GET['delete']);


    $delete_sql =
        "DELETE FROM staff
         WHERE staff_id = ?";


    $stmt = mysqli_prepare(
        $conn,
        $delete_sql
    );


    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $staff_id
        );


        if (mysqli_stmt_execute($stmt)) {

            header(
                "Location: staff.php?deleted=1"
            );

            exit();

        }

    }

}


// ==========================================
// SUCCESS MESSAGE AFTER DELETE
// ==========================================

if (isset($_GET['deleted'])) {

    $message =
        "Staff member deleted successfully.";

    $message_type = "success";

}


// ==========================================
// GET ALL BRANCHES
// ==========================================

$branch_sql =
    "SELECT branch_id, branch_name, location
     FROM branches
     ORDER BY branch_name ASC";


$branch_result = mysqli_query(
    $conn,
    $branch_sql
);


// ==========================================
// GET ALL STAFF
// ==========================================

$staff_sql =
    "SELECT
        staff.staff_id,
        staff.first_name,
        staff.last_name,
        staff.specialization,
        staff.phone,
        branches.branch_name,
        branches.location

     FROM staff

     JOIN branches
        ON staff.branch_id =
           branches.branch_id

     ORDER BY staff.first_name ASC";


$staff_result = mysqli_query(
    $conn,
    $staff_sql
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
        Manage Staff | Haus of Beauty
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
            Staff Management
        </h1>


        <p>
            Add and manage Haus of Beauty
            hairstylists and staff members.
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
             ADD STAFF FORM
        =========================================== -->

        <div class="admin-form-card">


            <h2>
                Add New Staff Member
            </h2>


            <form
                action="staff.php"
                method="POST"
            >


                <!-- FIRST NAME -->

                <div class="form-group">

                    <label for="first_name">

                        First Name *

                    </label>


                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        placeholder="Enter first name"
                        required
                    >

                </div>


                <!-- LAST NAME -->

                <div class="form-group">

                    <label for="last_name">

                        Last Name *

                    </label>


                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        placeholder="Enter last name"
                        required
                    >

                </div>


                <!-- SPECIALIZATION -->

                <div class="form-group">

                    <label for="specialization">

                        Specialization

                    </label>


                    <input
                        type="text"
                        id="specialization"
                        name="specialization"
                        placeholder="e.g. Braiding, Hair Coloring"
                    >

                </div>

<!-- PHONE -->

<div class="form-group">

    <label for="phone">

        Phone Number

    </label>

    <input
        type="tel"
        id="phone"
        name="phone"
        placeholder="07XXXXXXXX"
    >

</div>


<!-- STAFF EMAIL -->

<div class="form-group">

    <label for="email">

        Staff Email Address *

    </label>

    <input
        type="email"
        id="email"
        name="email"
        placeholder="Enter staff email"
        required
    >

</div>


<!-- STAFF PASSWORD -->

<div class="form-group">

    <label for="password">

        Staff Password *

    </label>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Create staff password"
        required
    >

</div>
                


                <!-- BRANCH -->

                <div class="form-group">

                    <label for="branch_id">

                        Assign Branch *

                    </label>


                    <select
                        id="branch_id"
                        name="branch_id"
                        required
                    >


                        <option value="">

                            Select Branch

                        </option>


                        <?php

                        if (
                            $branch_result &&
                            mysqli_num_rows(
                                $branch_result
                            ) > 0
                        ):

                            while (
                                $branch =
                                mysqli_fetch_assoc(
                                    $branch_result
                                )
                            ):

                        ?>


                            <option
                                value="<?php

                                echo $branch[
                                    'branch_id'
                                ];

                                ?>"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $branch[
                                        'branch_name'
                                    ]
                                );

                                ?>

                                -

                                <?php

                                echo htmlspecialchars(
                                    $branch[
                                        'location'
                                    ]
                                );

                                ?>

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


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="btn"
                >

                    Add Staff Member

                </button>


            </form>


        </div>


        <!-- ==========================================
             STAFF LIST
        =========================================== -->

        <div class="admin-table-card">


            <h2>
                Current Staff Members
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Name
                            </th>

                            <th>
                                Specialization
                            </th>

                            <th>
                                Phone
                            </th>

                            <th>
                                Branch
                            </th>

                            <th>
                                Location
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        $staff_result &&
                        mysqli_num_rows(
                            $staff_result
                        ) > 0
                    ):

                        while (
                            $staff =
                            mysqli_fetch_assoc(
                                $staff_result
                            )
                        ):

                    ?>


                        <tr>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'staff_id'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'first_name'
                                    ]
                                );

                                ?>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'last_name'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'specialization'
                                    ] ??
                                    'Not specified'
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'phone'
                                    ] ??
                                    'Not provided'
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'branch_name'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'location'
                                    ]
                                );

                                ?>

                            </td>


                            <td>


                                <a
                                    href="staff.php?delete=<?php

                                    echo $staff[
                                        'staff_id'
                                    ];

                                    ?>"
                                    class="delete-btn"
                                    onclick="return confirm(
                                        'Are you sure you want to delete this staff member?'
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
                                colspan="7"
                            >

                                No staff members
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