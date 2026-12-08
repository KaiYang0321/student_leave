
<?php

session_start();

// Default Form Data
$error = array();

$data = array(
    "name" => "",
    "ic_number" => "",
    "email" => "",
    "student_id" => "",
    "leave_date" => "",
    "reason" => ""
);

// Check Selected Button
$show = isset($_GET['show']) ? $_GET['show'] : "";

// SESSION
if ($show == "session") {

    if (isset($_SESSION['form_data'])) {
        $data = $_SESSION['form_data'];
    }

}

// COOKIES
if ($show == "cookies") {

    $cookie_names = array(
        "name",
        "ic_number",
        "email",
        "student_id",
        "leave_date",
        "reason"
    );

    foreach ($cookie_names as $field) {

        if (isset($_COOKIE[$field])) {
            $data[$field] = $_COOKIE[$field];
        }

    }

}

// MYSQL
if ($show == "mysql") {

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "student_leave_db"
    );

    if (!$conn->connect_error) {

        $result = $conn->query(
            "SELECT * FROM leave_application WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {

            $data = $result->fetch_assoc();

        }

        $conn->close();

    }

}

// Previous Input
if (isset($_SESSION['old_data'])) {

    $data = $_SESSION['old_data'];

    unset($_SESSION['old_data']);

}

// Error Message
if (isset($_SESSION['errors'])) {

    $error = $_SESSION['errors'];

    unset($_SESSION['errors']);

}

// Load Interface
require 'borang.view.php';

?>
