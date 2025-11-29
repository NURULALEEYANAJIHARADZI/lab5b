<?php
session_start();

include 'Database.php';

$database = new Database();
$db = $database->getConnection();

$matric = $_POST['matric'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = $db->prepare($sql);
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['matric'] = $row['matric'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        header("Location: Display.php");
        exit();
    }
}

header("Location: Login.php?error=1");
exit();
?>
