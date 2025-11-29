<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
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

        .title-row {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        .icon {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #bbb;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #abd36bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #4bb84dff;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }

        a {
            color: purple;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="title-row">
        <img src="profile.png" class="icon">
        <h2>User Login</h2>
    </div>

    <form action="Authenticate.php" method="POST">
        <label>Matric:</label>
        <input type="text" name="matric" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <?php
    if (isset($_GET['error']) && $_GET['error'] == 1) {
        echo "<p class='error'>Invalid username or password, try login again.</p>";
    }
    ?>

    <p style="margin-top:15px; text-align:center;">
        <a href="RegistrationPage.php">Register</a> here if you have not.
    </p>

</div>

</body>
</html>
