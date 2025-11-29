<?php
include 'Database.php';

$database = new Database();
$db = $database->getConnection();

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = $_POST['password'];
$role = $_POST['role'];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)";
$stmt = $db->prepare($sql);
$stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);

if ($stmt->execute()) {
    header("Location: Display.php"); 
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$db->close();
?>
