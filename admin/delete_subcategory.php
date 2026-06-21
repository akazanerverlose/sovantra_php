<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "project2";

$conn = new mysqli($localhost, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("No record selected.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM subcategories WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: Subcategories.php?msg=deleted");
    exit();
} else {
    $error = $conn->error;
    $stmt->close();
    $conn->close();
    die("Error deleting record: " . htmlspecialchars($error));
}
?>