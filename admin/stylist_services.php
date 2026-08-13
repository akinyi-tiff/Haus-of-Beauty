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
// ASSIGN SERVICE TO STYLIST
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_id = intval($_POST['staff_id']);
    $service_id = intval($_POST['service_id']);


    // Check that values are valid

    if ($staff_id <= 0 || $service_id <= 0) {

        $message =
            "Please select a hairstylist and a service.";

        $message_type = "error";

    } else {


        // Check if this assignment already exists

        $check_sql =
            "SELECT stylist_service_id
             FROM stylist_services
             WHERE staff_id = ?
             AND service_id = ?";


        $check_stmt = mysqli_prepare(
            $conn,
            $check_sql
        );


        if ($check_stmt) {

            mysqli_stmt_bind_param(
                $check_stmt,
                "ii",
                $staff_id,
                $service_id
            );


            mysqli_stmt_execute(
                $check_stmt
            );


            $check_result =
                mysqli_stmt_get_result(
                    $check_stmt
                );


            if (
                mysqli_num_rows(
                    $check_result
                ) > 0
            ) {

                $message =
                    "This service is already assigned to this hairstylist.";

                $message_type = "error";

            } else {


                // ==========================================
                // INSERT ASSIGNMENT
                // ==========================================

                $sql =
                    "INSERT INTO stylist_services
                    (
                        staff_id,
                        service_id
                    )
                    VALUES (?, ?)";


                $stmt = mysqli_prepare(
                    $conn,
                    $sql
                );


                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ii",
                        $staff_id,
                        $service_id
                    );


                    if (
                        mysqli_stmt_execute(
                            $stmt
                        )
                    ) {

                        $message =
                            "Service successfully assigned to the hairstylist.";

                        $message_type =
                            "success";

                    } else {

                        $message =
                            "Unable to assign service.";

                        $message_type =
                            "error";

                    }


                    mysqli_stmt_close(
                        $stmt
                    );

                } else {

                    $message =
                        "Database error: " .
                        mysqli_error($conn);

                    $message_type =
                        "error";

                }

            }


            mysqli_stmt_close(
                $check_stmt
            );

        }

    }

}


// ==========================================
// REMOVE SERVICE ASSIGNMENT
// ==========================================

if (
    isset($_GET['delete'])
) {

    $stylist_service_id =
        intval(
            $_GET['delete']
        );


    $delete_sql =
        "DELETE FROM stylist_services
         WHERE stylist_service_id = ?";


    $stmt = mysqli_prepare(
        $conn,
        $delete_sql
    );


    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $stylist_service_id
        );


        if (
            mysqli_stmt_execute(
                $stmt
            )
        ) {

            header(
                "Location: stylist_services.php?deleted=1"
            );

            exit();

        }

    }

}


// ==========================================
// DELETE SUCCESS MESSAGE
// ==========================================

if (
    isset($_GET['deleted'])
) {

    $message =
        "Service assignment removed successfully.";

    $message_type =
        "success";

}


// ==========================================
// GET ALL STAFF
// ==========================================

$staff_sql =
    "SELECT
        staff_id,
        first_name,
        last_name,
        specialization

     FROM staff

     ORDER BY first_name ASC";


$staff_result =
    mysqli_query(
        $conn,
        $staff_sql
    );


// ==========================================
// GET ALL SERVICES
// ==========================================

$service_sql =
    "SELECT
        service_id,
        service_name

     FROM services

     ORDER BY service_name ASC";


$service_result =
    mysqli_query(
        $conn,
        $service_sql
    );


// ==========================================
// GET ALL ASSIGNMENTS
// ==========================================

$assignment_sql =
    "SELECT

        stylist_services.stylist_service_id,

        staff.first_name,

        staff.last_name,

        staff.specialization,

        services.service_name,

        services.price

     FROM stylist_services

     JOIN staff

        ON stylist_services.staff_id =
           staff.staff_id

     JOIN services

        ON stylist_services.service_id =
           services.service_id

     ORDER BY
        staff.first_name ASC,
        services.service_name ASC";


$assignment_result =
    mysqli_query(
        $conn,
        $assignment_sql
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
        Stylist Services | Haus of Beauty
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
            Stylist Services Management
        </h1>


        <p>
            Assign specific hair services
            to Haus of Beauty hairstylists.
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
             ASSIGN SERVICE FORM
        =========================================== -->

        <div class="admin-form-card">


            <h2>
                Assign Service to Hairstylist
            </h2>


            <form
                action="stylist_services.php"
                method="POST"
            >


                <!-- SELECT STYLIST -->

                <div class="form-group">

                    <label for="staff_id">

                        Select Hairstylist *

                    </label>


                    <select
                        id="staff_id"
                        name="staff_id"
                        required
                    >


                        <option value="">

                            Choose a Hairstylist

                        </option>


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


                            <option
                                value="<?php

                                echo $staff[
                                    'staff_id'
                                ];

                                ?>"
                            >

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

                                -

                                <?php

                                echo htmlspecialchars(
                                    $staff[
                                        'specialization'
                                    ] ??
                                    'General Hairstylist'
                                );

                                ?>

                            </option>


                        <?php

                            endwhile;

                        else:

                        ?>


                            <option value="">

                                No hairstylists available

                            </option>


                        <?php endif; ?>


                    </select>

                </div>


                <!-- SELECT SERVICE -->

                <div class="form-group">

                    <label for="service_id">

                        Select Service *

                    </label>


                    <select
                        id="service_id"
                        name="service_id"
                        required
                    >


                        <option value="">

                            Choose a Service

                        </option>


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


                            <option
                                value="<?php

                                echo $service[
                                    'service_id'
                                ];

                                ?>"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $service[
                                        'service_name'
                                    ]
                                );

                                ?>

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


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="btn"
                >

                    Assign Service

                </button>


            </form>


        </div>


        <!-- ==========================================
             ASSIGNMENT LIST
        ============================================ -->

        <div class="admin-table-card">


            <h2>
                Current Stylist Service Assignments
            </h2>


            <div class="table-responsive">


                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Hairstylist
                            </th>

                            <th>
                                Specialization
                            </th>

                            <th>
                                Service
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
                        $assignment_result &&
                        mysqli_num_rows(
                            $assignment_result
                        ) > 0
                    ):

                        while (
                            $assignment =
                            mysqli_fetch_assoc(
                                $assignment_result
                            )
                        ):

                    ?>


                        <tr>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $assignment[
                                        'stylist_service_id'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $assignment[
                                        'first_name'
                                    ]
                                );

                                ?>

                                <?php

                                echo htmlspecialchars(
                                    $assignment[
                                        'last_name'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $assignment[
                                        'specialization'
                                    ] ??
                                    'General Hairstylist'
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $assignment[
                                        'service_name'
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                KSh

                                <?php

                                echo number_format(
                                    $assignment[
                                        'price'
                                    ],
                                    2
                                );

                                ?>

                            </td>


                            <td>


                                <a
                                    href="stylist_services.php?delete=<?php

                                    echo $assignment[
                                        'stylist_service_id'
                                    ];

                                    ?>"
                                    class="delete-btn"
                                    onclick="return confirm(
                                        'Are you sure you want to remove this service assignment?'
                                    );"
                                >

                                    Remove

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

                                No service assignments
                                have been created yet.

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