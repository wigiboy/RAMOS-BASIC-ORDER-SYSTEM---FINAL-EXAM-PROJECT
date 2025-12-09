<?php 
session_start();

// If already logged in, go to index
if(isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $login_success = false;

    // Check if users.txt exists
    if (file_exists("users.txt")) {
        // Read file line by line
        $users = file("users.txt", FILE_IGNORE_NEW_LINES);
        
        foreach ($users as $user) {
            // Check if line is not empty
            if(!empty($user)){
                // Split stored data by comma
                $credentials = explode(",", $user);
                
                // Ensure the line has both username and password
                if(count($credentials) == 2) {
                    $stored_user = trim($credentials[0]);
                    $stored_pass = trim($credentials[1]);

                    if ($username == $stored_user && $password == $stored_pass) {
                        $_SESSION['username'] = $username;
                        $login_success = true;
                        break;
                    }
                }
            }
        }
    }

    if ($login_success) {
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Incorrect username or password, or no account found.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            width: 312px; /* Matches input width */
        }
        a {
            display: block;
            margin-top: 10px;
            color: purple;
            text-decoration: underline;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Login here</h2>
    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="username here" required>
        <input type="password" name="password" placeholder="password here" required>
        <button type="submit">login</button>
    </form>
    
    <a href="registeruser.php">Register</a>

</body>
</html>