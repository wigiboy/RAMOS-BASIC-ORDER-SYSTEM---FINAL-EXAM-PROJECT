<?php
session_start();

// Security Check: If not logged in, redirect to login page
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Menu Array (Must match the items in index.php)
$menu = [
    "Fishball" => 30,
    "Kikiam" => 40,
    "Corndog" => 50
];

$order = "";
$quantity = 0;
$cash = 0;
$total_price = 0;
$change = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order = $_POST['order'];
    $quantity = (int)$_POST['quantity'];
    $cash = (int)$_POST['cash'];

    if (array_key_exists($order, $menu)) {
        $price_per_item = $menu[$order];
        $total_price = $price_per_item * $quantity;
        $change = $cash - $total_price;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <style>
        body {
            /* Matches the Serif font in the screenshot */
            font-family: "Times New Roman", Times, serif; 
            font-size: 20px;
            font-weight: bold; /* Text appears thick in the screenshot */
            margin: 20px;
            color: black;
            background-color: white;
        }
        
        /* Adds spacing between the lines */
        .line {
            margin-bottom: 25px; 
        }
    </style>
</head>
<body>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        
        <?php if ($cash < $total_price): ?>
            <div class="line" style="color: red;">
                Sorry, balance not enough.
            </div>
        <?php else: ?>
            
            <div class="line">The total cost is <?php echo $total_price; ?></div>
            
            <div class="line">Your change is <?php echo $change; ?></div>
            
            <div class="line">Thanks for the order! <?php echo $_SESSION['username']; ?></div>
            
        <?php endif; ?>

    <?php endif; ?>

</body>
</html>