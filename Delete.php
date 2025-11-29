<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: Login.php");
    exit();
}

include 'Database.php';

$database = new Database();
$conn = $database->getConnection();

$matric = isset($_GET['matric']) ? $_GET['matric'] : '';
if (empty($matric)) die("Matric missing!");

$stmt = $conn->prepare("SELECT * FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) die("User not found.");

if ($user['role'] == 'lecturer') {
    echo "<script>
            alert('Cannot delete a lecturer!');
            window.location.href='Display.php';
          </script>";
    exit();
}

if (isset($_POST['confirm'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    if ($stmt->execute()) {
        header("Location: Display.php");
        exit;
    } else {
        $error = "Delete failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #c7ffddff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #ffddddff;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            text-align: center;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.66);
        }
        button, .cancel-btn {
            padding: 12px 25px;
            margin: 10px 5px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        button {
            background: #ff4d4d;
            color: #fff;
        }
        .cancel-btn {
            background: #ccc;
            color: #000;
            text-decoration: none;
            display: inline-block;
        }
        button:hover { background: #e60000; }
        .cancel-btn:hover { background: #aaa; }
    </style>
</head>
<body>

<div class="container">
    <h2>Are you sure you want to delete this user?</h2>
    <p><strong>Matric:</strong> <?= htmlspecialchars($user['matric']) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <button type="submit" name="confirm">Yes, Delete</button>
        <a href="Display.php" class="cancel-btn">Cancel</a>
    </form>
</div>

</body>
</html>
