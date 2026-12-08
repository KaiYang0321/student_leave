<?php
session_start();

$error = array();
$data = array(
    "name" => "",
    "ic_number" => "",
    "email" => "",
    "student_id" => "",
    "leave_date" => "",
    "reason" => ""
);

$show = isset($_GET['show']) ? $_GET['show'] : "";

// Display Session Data
if ($show == "session") {

    if (isset($_SESSION['form_data'])) {
        $data = $_SESSION['form_data'];
    }

}

// Display Cookies Data
if ($show == "cookies") {

    $cookie_names = array(
        "name", "ic_number", "email",
        "student_id", "leave_date", "reason"
    );

    foreach ($cookie_names as $field) {

        if (isset($_COOKIE[$field])) {
            $data[$field] = $_COOKIE[$field];
        }

    }

}

// Display MySQL Data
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

// Display Previous Input if Validation Failed
if (isset($_SESSION['old_data'])) {

    $data = $_SESSION['old_data'];
    unset($_SESSION['old_data']);

}

if (isset($_SESSION['errors'])) {

    $error = $_SESSION['errors'];
    unset($_SESSION['errors']);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Borang Permohonan Cuti Pelajar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Three Buttons -->
    <div class="text-end mb-3">

        <a href="index.php?show=session"
        class="btn btn-primary btn-sm">
            Session
        </a>

        <a href="index.php?show=cookies"
        class="btn btn-success btn-sm">
            Cookies
        </a>

        <a href="index.php?show=mysql"
        class="btn btn-warning btn-sm">
            MySQL
        </a>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <!-- Form Title -->
                <div class="card-header bg-primary text-white text-center">

                    <h3>Borang Permohonan Cuti Pelajar</h3>

                </div>

                <div class="card-body">

                    <form action="proses.php" method="POST">

                        <h5 class="mb-3">Butiran Permohonan</h5>

                        <!-- Nama Penuh -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama Penuh <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['name']); ?>">

                            <?php if (isset($error['name'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $error['name']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <!-- IC Number -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nombor Kad Pengenalan
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="ic_number"
                            class="form-control"
                            maxlength="12"
                            value="<?php echo htmlspecialchars($data['ic_number']); ?>">

                            <?php if (isset($error['ic_number'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $error['ic_number']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <!-- Email -->
                        <div class="mb-3">

                            <label class="form-label">
                                E-mel <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="email"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['email']); ?>">

                            <?php if (isset($error['email'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $error['email']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <!-- Student ID -->
                        <div class="mb-3">

                            <label class="form-label">
                                Student ID <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="student_id"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['student_id']); ?>">

                            <?php if (isset($error['student_id'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $error['student_id']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <!-- Leave Date -->
                        <div class="mb-3">

                            <label class="form-label">
                                Tarikh Cuti <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                            name="leave_date"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['leave_date']); ?>">

                            <?php if (isset($error['leave_date'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $error['leave_date']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <!-- Reason -->
                        <div class="mb-3">

                            <label class="form-label">
                                Sebab Cuti <span class="text-danger">*</span>
                            </label>

                            <textarea name="reason"
                            class="form-control"
                            rows="4"><?php echo htmlspecialchars($data['reason']); ?></textarea>

                            <?php if (isset($error['reason'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $error['reason']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">

                            <button type="submit"
                            name="submit"
                            class="btn btn-primary">
                                Submit
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
