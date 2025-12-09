<?php 
session_start();

// Security Check: If not logged in, redirect to login page
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 20px;
        }
        h1 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
            margin-top: 0;
        }
        h2 {
            font-size: 24px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .user-name {
            color: red; /* Matches red username in image */
        }
        ul {
            list-style-type: disc;
            margin-top: 10px;
            margin-bottom: 20px;
            padding-left: 40px;
        }
        li {
            font-size: 18px;
            margin-bottom: 2px;
        }
        a {
            color: blue;
            text-decoration: underline;
            font-size: 16px;
            margin-bottom: 10px;
            display: inline-block;
        }
        .form-group {
            margin-bottom: 10px;
            font-size: 18px;
        }
        select {
            font-family: "Times New Roman", Times, serif;
            font-size: 16px;
        }
        input[type="number"] {
            font-family: "Times New Roman", Times, serif;
            font-size: 16px;
        }
        input[type="submit"] {
            font-family: Arial, sans-serif; /* Buttons usually default to sans-serif */
            font-size: 14px;
            margin-top: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <h1>Welcome to the canteen, <span class="user-name"><?php echo $_SESSION['username']; ?></span></h1>

    <h2>Here are the prices:</h2>

    <a href="logout.php">Logout</a>

    <ul>
        <li>Fishball - 30 PHP</li>
        <li>Kikiam - 40 PHP</li>
        <li>Corndog - 50 PHP</li>
    </ul>

    <form action="handleForms.php" method="POST">
        
        <div class="form-group">
            Choose your order: 
            <select name="order">
                <option value="Fishball">Fishball</option>
                <option value="Kikiam">Kikiam</option>
                <option value="Corndog">Corndog</option>
            </select>
        </div>

        <div class="form-group">
            Quantity: 
            <input type="number" name="quantity" required min="1">
        </div>

        <div class="form-group">
            Cash: 
            <input type="number" name="cash" required min="0">
        </div>

        <input type="submit" value="Submit">
    </form>

</body>
</html>