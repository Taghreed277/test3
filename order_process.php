<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gamezone_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = "";
    if (isset($_POST['name'])) {
        $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    }

    $dob = "";
    if (isset($_POST['dob'])) {
        $dob = mysqli_real_escape_string($conn, trim($_POST['dob']));
    }

    $phone = "";
    if (isset($_POST['phone'])) {
        $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    }

    $email = "";
    if (isset($_POST['email'])) {
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    }

    $game = "";
    if (isset($_POST['game'])) {
        $game = mysqli_real_escape_string($conn, trim($_POST['game']));
    }

    $quantity = 1;
    if (isset($_POST['quantity'])) {
        $quantity = (int)$_POST['quantity'];
    }

    $unit_price = 0;
    if ($game == "Neon Circuit") {
        $unit_price = 149;
    } elseif ($game == "Skyforge Islands") {
        $unit_price = 119;
    } elseif ($game == "Pixel Harvest") {
        $unit_price = 79;
    }

    $total_price = $unit_price * $quantity;
    if ($unit_price > 0 && $quantity > 0) {
        $sql = "INSERT INTO orders (customer_name, dob, phone, email, game, quantity, total_price) 
                VALUES ('$name', '$dob', '$phone', '$email', '$game', '$quantity', '$total_price')";

        if (mysqli_query($conn, $sql)) {
            echo "Order saved successfully! Total Price: " . $total_price . " SAR";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid game or quantity.";
    }

} else {
    header("Location: purchase.html");
    exit();
}

mysqli_close($conn);
?>
