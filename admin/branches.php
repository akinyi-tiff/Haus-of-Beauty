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
// ADD NEW BRANCH
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $branch_name = trim($_POST['branch_name']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);


    // Check required fields

    if (
        empty($branch_name) ||
        empty($location)
    ) {

        $message =
            "Please enter the branch name and location.";

        $message_type = "error";

    } else {


        // Insert branch

        $sql = "INSERT INTO branches
                (
                    branch_name,
                    location,
                    phone,
                    email
                )
                VALUES (?, ?, ?, ?)";


        $stmt = mysqli_prepare(
            $conn,
            $sql
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $branch_name,
                $location,
                $phone,
                $email
            );


            if (mysqli_stmt_execute($stmt)) {

                $message =
                    "Branch added successfully.";

                $message_type = "success";

            } else {

                $message =
                    "Unable to add branch.";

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
// DELETE BRANCH
// ==========================================

if (isset($_GET['delete'])) {

    $branch_id =
        intval($_GET['delete']);


    $delete_sql =
        "DELETE FROM branches
         WHERE branch_id = ?";


    $stmt = mysqli_prepare(
        $conn,
        $delete_sql
    );


    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $branch_id
        );


        if (mysqli_stmt_execute($stmt)) {

            header(
                "Location: branches.php?deleted=1"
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
        "Branch deleted successfully.";

    $message_type = "success";

}


// ==========================================
// GET ALL BRANCHES
// ==========================================

$branch_sql =
    "SELECT
        branch_id,
        branch_name,
        location,
        phone,
        email

     FROM branches

     ORDER BY branch_name ASC";


$branch_result = mysqli_query(
    $conn,
    $branch_sql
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
        Manage Branches | Haus of Beauty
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
            Branch Management
        </h1>


        <p>
            Add and manage Haus of Beauty
            salon branches.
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
             ADD BRANCH FORM
        =========================================== -->

        <div class="admin-form-card">


            <h2>
                Add New Branch
            </h2>


            <form
                action="branches.php"
                method="POST"
            >


                <!-- BRANCH NAME -->

                <div class="form-group">

                    <label for="branch_name">

                        Branch Name *

                    </label>


                    <input
                        type="text"
                        id="branch_name"
                        name="branch_name"
                        placeholder="e.g. Haus of Beauty - Dagoretti"
                        required
                    >

                </div>


                <!-- LOCATION -->

                <div class="form-group">

                    <label for="location">

                        Location *

                    </label>


                    <input
                        type="text"
                        id="location"
                        name="location"
                        placeholder="e.g. Dagoretti, Nairobi"
                        required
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


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">

                        Branch Email

                    </label>


                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="branch@example.com"
                    >

                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="btn"
                >

                    Add Branch

                </button>


            </form>


        </div>


        <!-- ==========================================
             BRANCH LIST
        =========================================== -->

        <div class="admin-table-card">


            <h2>
                Current Branches
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Branch Name
                            </th>

                            <th>
                                Location
                            </th>

                            <th>
                                Phone
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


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


                        <tr>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $branch[
                                        'branch_id'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $branch[
                                        'branch_name'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $branch[
                                        'location'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo !empty(
                                    $branch[
                                        'phone'
                                    ]
                                )

                                ?

                                htmlspecialchars(
                                    $branch[
                                        'phone'
                                    ]
                                )

                                :

                                'Not provided';

                                ?>

                            </td>


                            <td>

                                <?php

                                echo !empty(
                                    $branch[
                                        'email'
                                    ]
                                )

                                ?

                                htmlspecialchars(
                                    $branch[
                                        'email'
                                    ]
                                )

                                :

                                'Not provided';

                                ?>

                            </td>


                            <td>


                                <a
                                    href="branches.php?delete=<?php

                                    echo $branch[
                                        'branch_id'
                                    ];

                                    ?>"
                                    class="delete-btn"
                                    onclick="return confirm(
                                        'Are you sure you want to delete this branch? Deleting a branch may also delete staff assigned to it. Continue?'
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

                                No branches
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