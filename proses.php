<?php

session_start();

if (isset($_POST['submit'])) {

    // Get Form Data
    $name = trim($_POST['name']);
    $ic_number = trim($_POST['ic_number']);
    $email = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);
    $leave_date = trim($_POST['leave_date']);
    $reason = trim($_POST['reason']);

    // Store Form Data
    $data = array(
        "name" => $name,
        "ic_number" => $ic_number,
        "email" => $email,
        "student_id" => $student_id,
        "leave_date" => $leave_date,
        "reason" => $reason
    );

    // Validation
    $error = array();

    if ($name == "") {
        $error['name'] = "Sila isi nama penuh.";
    }

    if ($ic_number == "") {
        $error['ic_number'] = "Sila isi nombor kad pengenalan.";
    } else if (!ctype_digit($ic_number)) {
        $error['ic_number'] =
        "Nombor kad pengenalan mestilah angka semata-mata.";
    } else if (strlen($ic_number) != 12) {
        $error['ic_number'] =
        "Nombor kad pengenalan mestilah 12 digit.";
    }

    if ($email == "") {
        $error['email'] = "Sila isi alamat e-mel anda.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "E-mel anda tidak lengkap.";
    }

    if ($student_id == "") {
        $error['student_id'] = "Sila isi Student ID.";
    }

    if ($leave_date == "") {
        $error['leave_date'] = "Sila pilih tarikh cuti.";
    }

    if ($reason == "") {
        $error['reason'] = "Sila isi sebab cuti.";
    }

    // If Validation Failed
    if (!empty($error)) {

        $_SESSION['errors'] = $error;
        $_SESSION['old_data'] = $data;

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

    // Check Existing Data
    $check = $conn->query(
        "SELECT id FROM leave_application WHERE id = 1"
    );

    if ($check->num_rows > 0) {

        // UPDATE Existing Data
        $stmt = $conn->prepare(
            "UPDATE leave_application SET
            name = ?,
            ic_number = ?,
            email = ?,
            student_id = ?,
            leave_date = ?,
            reason = ?
            WHERE id = 1"
        );

    } else {

        // INSERT New Data
        $stmt = $conn->prepare(
            "INSERT INTO leave_application
            (id, name, ic_number, email,
            student_id, leave_date, reason)
            VALUES (1, ?, ?, ?, ?, ?, ?)"
        );

    }

    // Bind Data
    $stmt->bind_param(
        "ssssss",
        $name,
        $ic_number,
        $email,
        $student_id,
        $leave_date,
        $reason
    );

    // Execute Query
    if ($stmt->execute()) {

        // SESSION (Until Browser Session Ends)
        $_SESSION['form_data'] = $data;

        // COOKIES (1 Minutes)
        $cookie_time = time() + 60;

        setcookie("name", $name, $cookie_time, "/");
        setcookie("ic_number", $ic_number, $cookie_time, "/");
        setcookie("email", $email, $cookie_time, "/");
        setcookie("student_id", $student_id, $cookie_time, "/");
        setcookie("leave_date", $leave_date, $cookie_time, "/");
        setcookie("reason", $reason, $cookie_time, "/");

        $stmt->close();
        $conn->close();

        // Return to index.php
        header("Location: index.php?show=session");
        exit();

    } else {

        $stmt->close();
        $conn->close();

        die("Application failed!");
    }

} else {

    header("Location: index.php");
    exit();

}

?>
