<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: Login.php");
    exit();
}

include 'Database.php';
include 'User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$result = $user->getUsers();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Users</title>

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
            width: 600px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.66);
        }

        .title-row {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        .title-row .icon {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        table th {
            background: #abd36bff;
            padding: 10px;
            color: white;
        }

        table td {
            padding: 10px;
            text-align: center;
        }

        table tr:nth-child(even) {
            background: #f3f3f3;
        }

        a {
            text-decoration: underline;
            color: blue;
            font-weight: bold;
        }

        a:hover {
            color: darkblue;
        }

        .logout-btn {
            background: #ff6666;
            padding: 8px 15px;
            border-radius: 5px;
            color: white !important;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #d9534f;
        }
    </style>

</head>

<body>

<div class="container">
    <div style="text-align: right; margin-bottom: 15px;">
        <a href="Logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="title-row">
        <img src="list.png" class="icon">
        <h2>User List</h2>
    </div>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) { ?>
                
                <tr>
                    <td><?php echo $row["matric"]; ?></td>
                    <td><?php echo $row["name"]; ?></td>
                    <td><?php echo $row["role"]; ?></td>

                    <td><a href="Update.php?matric=<?php echo $row["matric"]; ?>">Update</a></td>
                    <td><a href="Delete.php?matric=<?php echo $row["matric"]; ?>">Delete</a></td>
                </tr>

            <?php }
        } else {
            echo "<tr><td colspan='5'>No users found</td></tr>";
        }

        $db->close();
        ?>
    </table>

</div>

</body>
</html>
