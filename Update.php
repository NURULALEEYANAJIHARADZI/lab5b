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

if (isset($_POST['update'])) {
    $newName = trim($_POST['name']);
    $newRole = trim($_POST['role']);

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $newName, $newRole, $matric);
    if ($stmt->execute()) {
        header("Location: Display.php");
        exit;
    } else {
        $error = "Update failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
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
            padding: 35px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.66);
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #bbb;
        }

        button {
            cursor: pointer;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }

        .title-row {
            display: flex;
            align-items: center;
            justify-content: center; /* centers the entire row */
            margin-bottom: 20px;
        }

        .title-row .icon {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .button-row {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            gap: 10px;
        }

        .button-row button,
        .button-row .cancel-btn {
            flex: 1;
            width: 48%;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            border: none;
        }

        .button-row button {
            background: #abd36bff;
            color: #fff;
        }

        .button-row .cancel-btn {
            background: #ccc;
            color: #000;
            display: inline-block;
        }

        .button-row button:hover {
            background: #89b95aff;
        }

        .button-row .cancel-btn:hover {
            background: #aaa;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="title-row">
    <img src="update.png" class="icon">
    <h2>Update User</h2>
    </div>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="post" onsubmit="return confirmUpdate()">
        <label>Matric:</label>
        <input type="text" value="<?= htmlspecialchars($user['matric']) ?>" disabled>

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Access Level:</label>
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student" <?= $user['role'] == 'student' ? 'selected' : '' ?>>student</option>
            <option value="lecturer" <?= $user['role'] == 'lecturer' ? 'selected' : '' ?>>lecturer</option>
        </select>

        <div class="button-row">
            <button type="submit" name="update">Update</button>
            <a href="Display.php" class="cancel-btn">Cancel</a>
        </div>
    </form>
</div>

<script>
function confirmUpdate() {
    return confirm("Are you sure you want to update this user?");
}
</script>

</body>
</html>
