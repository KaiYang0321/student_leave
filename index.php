<?php
session_start();

$error = "";
$success = "";

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

$show = isset($_GET['show']) ? $_GET['show'] : "";

// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "student_leave_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Cuti Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Clickable Buttons -->
    <div class="text-end mb-3">

        <a href="index.php?show=session#output"
        class="badge bg-primary text-decoration-none p-2">
            [Session]
        </a>

        <a href="index.php?show=cookies#output"
        class="badge bg-success text-decoration-none p-2">
            [Cookies]
        </a>

        <a href="index.php?show=mysql#output"
        class="badge bg-warning text-dark text-decoration-none p-2">
            [MySQL]
        </a>

    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white text-center">
                    <h3>Borang Permohonan Cuti Pelajar</h3>
                    <p class="mb-0">Student Leave Application Form</p>
                </div>

                <div class="card-body">

                    <?php if ($error != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php } ?>

                    <?php if ($success != "") { ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php } ?>

                    <?php if (isset($_COOKIE['student_name'])) { ?>
                        <div class="alert alert-info">
                            Welcome back,
                            <?php echo htmlspecialchars($_COOKIE['student_name']); ?>
                        </div>
                    <?php } ?>

                    <!-- Application Form -->
                    <form action="proses.php" method="POST">

                        <table class="table table-bordered">

                            <tr>
                                <th colspan="2" class="table-primary text-center">
                                    STUDENT INFORMATION
                                </th>
                            </tr>

                            <tr>
                                <td>Nama Pelajar</td>
                                <td>
                                    <input type="text" name="name"
                                    class="form-control"
                                    value="<?php echo isset($_COOKIE['student_name']) ? htmlspecialchars($_COOKIE['student_name']) : ''; ?>"
                                    required>
                                </td>
                            </tr>

                            <tr>
                                <td>Student ID</td>
                                <td>
                                    <input type="text" name="student_id"
                                    class="form-control" required>
                                </td>
                            </tr>

                            <tr>
                                <td>Tarikh Cuti</td>
                                <td>
                                    <input type="date" name="leave_date"
                                    class="form-control" required>
                                </td>
                            </tr>

                            <tr>
                                <td>Sebab Cuti</td>
                                <td>
                                    <textarea name="reason"
                                    class="form-control"
                                    rows="4" required></textarea>
                                </td>
                            </tr>

                        </table>

                        <div class="text-center">

                            <button type="submit" name="submit"
                            class="btn btn-primary">
                                Submit Application
                            </button>

                            <button type="reset"
                            class="btn btn-secondary">
                                Reset
                            </button>

                        </div>

                    </form>

                    <!-- OUTPUT SECTION -->
                    <div id="output" class="mt-4">

                        <?php if ($show == "session") { ?>

                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    SESSION OUTPUT
                                </div>

                                <div class="card-body">
                                    <?php
                                    if (isset($_SESSION['student_name'])) {
                                        echo "Student Name: " .
                                        htmlspecialchars($_SESSION['student_name']);
                                    } else {
                                        echo "No Session Data Found.";
                                    }
                                    ?>
                                </div>
                            </div>

                        <?php } ?>

                        <?php if ($show == "cookies") { ?>

                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    COOKIES OUTPUT
                                </div>

                                <div class="card-body">
                                    <?php
                                    if (isset($_COOKIE['student_name'])) {
                                        echo "Student Name: " .
                                        htmlspecialchars($_COOKIE['student_name']);

                                        echo "<br>Cookie Expiry: 1 Day";
                                    } else {
                                        echo "No Cookie Data Found or Cookie Expired.";
                                    }
                                    ?>
                                </div>
                            </div>

                        <?php } ?>

                        <?php if ($show == "mysql") { ?>

                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    MYSQL OUTPUT
                                </div>

                                <div class="card-body">

                                    <?php
                                    $result = $conn->query(
                                        "SELECT * FROM leave_application ORDER BY id DESC"
                                    );

                                    if ($result->num_rows > 0) {
                                    ?>

                                        <table class="table table-bordered table-striped">

                                            <tr class="table-warning">
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Student ID</th>
                                                <th>Leave Date</th>
                                                <th>Reason</th>
                                            </tr>

                                            <?php while ($row = $result->fetch_assoc()) { ?>

                                                <tr>
                                                    <td><?php echo $row['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                                    <td><?php echo $row['leave_date']; ?></td>
                                                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                                </tr>

                                            <?php } ?>

                                        </table>

                                    <?php
                                    } else {
                                        echo "No MySQL Data Found.";
                                    }
                                    ?>

                                </div>
                            </div>

                        <?php } ?>

                        <?php if ($show == "submit" && isset($_SESSION['last_application_id'])) { ?>

                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    APPLICATION OUTPUT
                                </div>

                                <div class="card-body">

                                    <?php
                                    $id = (int) $_SESSION['last_application_id'];

                                    $stmt = $conn->prepare(
                                        "SELECT * FROM leave_application WHERE id = ?"
                                    );

                                    $stmt->bind_param("i", $id);
                                    $stmt->execute();

                                    $result = $stmt->get_result();

                                    if ($row = $result->fetch_assoc()) {
                                    ?>

                                        <p><b>Application Status:</b> Successfully Submitted</p>
                                        <p><b>Name:</b> <?php echo htmlspecialchars($row['name']); ?></p>
                                        <p><b>Student ID:</b> <?php echo htmlspecialchars($row['student_id']); ?></p>
                                        <p><b>Leave Date:</b> <?php echo $row['leave_date']; ?></p>
                                        <p><b>Reason:</b> <?php echo htmlspecialchars($row['reason']); ?></p>

                                    <?php
                                    }

                                    $stmt->close();
                                    ?>

                                </div>
                            </div>

                        <?php } ?>

                    </div>

                </div>

                <div class="card-footer text-center text-muted">
                    Student Leave Application System
                </div>

            </div>

        </div>
    </div>

</div>

</body>
</html>

<?php $conn->close(); ?>