<?php
require_once 'db.php';

// Staff accounts to create
$staff_accounts = [
    [
        "first_name" => "Grace",
        "last_name" => "Wanjiku",
        "email" => "grace@hausofbeauty.com",
        "password" => "Grace123"
    ],
    [
        "first_name" => "Mary",
        "last_name" => "Achieng",
        "email" => "mary@hausofbeauty.com",
        "password" => "Mary123"
    ],
    [
        "first_name" => "Faith",
        "last_name" => "Njeri",
        "email" => "faith@hausofbeauty.com",
        "password" => "Faith123"
    ],
    [
        "first_name" => "Kevin",
        "last_name" => "Otieno",
        "email" => "kevin@hausofbeauty.com",
        "password" => "Kevin123"
    ],
    [
        "first_name" => "Brenda",
        "last_name" => "Atieno",
        "email" => "brenda@hausofbeauty.com",
        "password" => "Brenda123"
    ],
    [
        "first_name" => "Jane",
        "last_name" => "Wambui",
        "email" => "jane@hausofbeauty.com",
        "password" => "Jane123"
    ],
    [
        "first_name" => "Ruth",
        "last_name" => "Akinyi",
        "email" => "ruth@hausofbeauty.com",
        "password" => "Ruth123"
    ],
    [
        "first_name" => "Sharon",
        "last_name" => "Njeri",
        "email" => "sharon@hausofbeauty.com",
        "password" => "Sharon123"
    ],

    [
        "first_name" => "Brian",
        "last_name" => "Kamau",
        "email" => "brian@hausofbeauty.com",
        "password" => "Brian123"
    ],

    [
        "first_name" => "Mercy",
        "last_name" => "Atieno",
        "email" => "mercy@hausofbeauty.com",
        "password" => "Mercy123"
    ],

    [
        "first_name" => "Ann",
        "last_name" => "Wanjiku",
        "email" => "ann@hausofbeauty.com",
        "password" => "Ann123"
    ],

    [
        "first_name" => "Carol",
        "last_name" => "Achieng",
        "email" => "carol@hausofbeauty.com",
        "password" => "Carol123"
    ],

    [
        "first_name" => "Esther",
        "last_name" => "Njeri",
        "email" => "esther@hausofbeauty.com",
        "password" => "Esther123"
    ],

    [
        "first_name" => "David",
        "last_name" => "Otieno",
        "email" => "david@hausofbeauty.com",
        "password" => "David123"
    ],

    [
        "first_name" => "Lydia",
        "last_name" => "Atieno",
        "email" => "lydia@hausofbeauty.com",
        "password" => "Lydia123"
    ],
];

foreach ($staff_accounts as $staff) {

    $hashed_password = password_hash($staff['password'], PASSWORD_DEFAULT);

    $sql = "UPDATE staff
            SET email = ?, password = ?
            WHERE first_name = ? AND last_name = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $staff['email'],
        $hashed_password,
        $staff['first_name'],
        $staff['last_name']
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Updated {$staff['first_name']} {$staff['last_name']}<br>";
    } else {
        echo "Error updating {$staff['first_name']}<br>";
    }

    mysqli_stmt_close($stmt);
}

echo "<br><strong>All staff accounts have been updated successfully!</strong>";

mysqli_close($conn);
?>