<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "project2";

$message = "";

$conn = new mysqli($localhost, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get id from query string
if (!isset($_GET['id'])) {
    die("No record selected.");
}

$id = intval($_GET['id']);

// Handle form submission (update)
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $gmail = $_POST['gmail'];

    $stmt = $conn->prepare("UPDATE subcategories SET name = ?, gender = ?, gmail = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $gender, $gmail, $id);

    if ($stmt->execute()) {
        $message = "Updated successfully";
        header("Location: Subcategories.php?msg=updated");
        exit();
    } else {
        $message = "Error: " . $conn->error;
    }

    $stmt->close();
}

// Fetch existing record to pre-fill the form
$stmt = $conn->prepare("SELECT * FROM subcategories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    die("Record not found.");
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Edit Subcategory | Upcube - Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body data-topbar="dark">

    <div id="layout-wrapper">

        <?php include('head.php'); ?>
        <?php include('sidebar.php'); ?>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Edit Subcategory</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Upcube</a></li>
                                        <li class="breadcrumb-item active">Edit Subcategory</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">

                                    <?php if ($message) { ?>
                                        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
                                    <?php } ?>

                                    <form method="POST" class="needs-validation">

                                        <div class="mb-3">
                                            <label class="form-label">Name</label>
                                            <input
                                                type="text"
                                                name="name"
                                                class="form-control"
                                                value="<?= htmlspecialchars($row['name']) ?>"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Gender</label>
                                            <select name="gender" class="form-control">
                                                <option value="Male" <?= $row['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                                <option value="Female" <?= $row['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Gmail</label>
                                            <input
                                                type="email"
                                                name="gmail"
                                                class="form-control"
                                                value="<?= htmlspecialchars($row['gmail']) ?>"
                                                required>
                                        </div>

                                        <button class="btn btn-primary" type="submit" name="submit">
                                            Update
                                        </button>
                                        <a href="Subcategories.php" class="btn btn-secondary">
                                            Cancel
                                        </a>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include('footer.php'); ?>

        </div>
    </div>

    <script src="assets/libs/jquery/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>