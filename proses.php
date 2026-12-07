<?php
session_start();

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $student_id = trim($_POST['student_id']);
    $leave_date = trim($_POST['leave_date']);
    $reason = trim($_POST['reason']);

    // Check empty fields
    if ($name == "" || $student_id == "" ||
        $leave_date == "" || $reason == "") {

        $_SESSION['error'] = "Please fill in all fields!";
        header("Location: index.php");
        exit();
    }

    // Connect to MySQL
    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "student_leave_db"
    );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert data into MySQL
    $stmt = $conn->prepare(
        "INSERT INTO leave_application
        (name, student_id, leave_date, reason)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $name,
        $student_id,
        $leave_date,
        $reason
    );

    if ($stmt->execute()) {

        // Session
        $_SESSION['student_name'] = $name;
        $_SESSION['last_application_id'] = $conn->insert_id;

        // Cookies (1 day)
        setcookie(
            "student_name",
            $name,
            time() + 86400,
            "/"
        );

        $_SESSION['success'] =
        "Your leave application submitted successfully!";

        $stmt->close();
        $conn->close();

        header("Location: index.php?show=submit#output");
        exit();

    } else {

        $_SESSION['error'] = "Application failed!";

        $stmt->close();
        $conn->close();

        header("Location: index.php");
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}
?>