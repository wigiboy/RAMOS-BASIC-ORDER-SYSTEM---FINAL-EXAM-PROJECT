<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Open (or create) users.txt and append the new user
    $file = fopen("users.txt", "a"); 
    fwrite($file, $username . "," . $password . "\n");
    fclose($file);
    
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
            border: 1px solid #999;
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
    <form action="registeruser.php" method="POST">
        <input type="text" name="username" placeholder="username here" required>
        <input type="password" name="password" placeholder="password here" required>
        <button type="submit">Register</button>
    </form>

</body>
</html>