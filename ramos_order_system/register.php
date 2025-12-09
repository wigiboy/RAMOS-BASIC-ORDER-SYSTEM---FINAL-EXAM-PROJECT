<?php 
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Save credentials to session to simulate a database
    $_SESSION['stored_username'] = $_POST['username'];
    $_SESSION['stored_password'] = $_POST['password'];
    
    // Redirect to login page after registration
    echo "<script>alert('Registration Successful!'); window.location.href='login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 50px;
        }
        h2 {
            font-size: 18px;
            font-weight: normal;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="password"] {
            display: block;
            width: 300px;
            padding: 5px;
            font-size: 32px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            color: #555;
        }
        input::placeholder {
            color: #888;
        }
        button {
            background-color: #eee;
            border: 1px solid #ccc;
            font-size: 32px;
            padding: 5px 20px;
            cursor: pointer;
            width: auto;
        }
    </style>
</head>
<body>

    <h2>Register here</h2>
    <form action="register.php" method="POST">
        <input type="text" name="username" placeholder="username here" required>
        <input type="password" name="password" placeholder="password here" required>
        <button type="submit">Register</button>
    </form>

</body>
</html>