<?php
// Connect the page to the XML data source
require "xml_helpers.php";
$xml = loadCustomers();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>GameZone - Game Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">GAME ZONE</div>
    <nav>
        <a href="game.php">GAME DETAILS</a>
        <a href="purchase.html">PURCHASE ORDER</a>
    </nav>
</header>

<div class="container">
    <div class="left-box">
        <img src="Neon _Circuit.webp" alt="Neon Circuit">
        <div class="card-info">
            <h2>Neon Circuit</h2>
            <p>Platform: PC</p>
            <p>Price: 149 SAR</p>
            <p>Neon Circuit is a futuristic puzzle adventure set in a digital city that has lost its power.
            You guide electric signals through glowing circuits, unlock new districts and solve puzzles
            that become harder with every level. The game features colourful neon graphics, energetic music
            and simple controls, so it suits both new and experienced players. Your goal is to repair the
            central processor and bring the whole city back to life.</p>
        </div>
    </div>

    <div class="right-box">
        <div class="order-box">
            <h2>ORDER PAGE</h2>
            <form action="order_process.php" method="POST">
                <div class="row">
                    <label>YOUR NAME:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="row">
                    <label>DATE OF BIRTH:</label>
                    <input type="date" name="dob" required>
                </div>
                <div class="row">
                    <label>TELEPHONE NUMBER:</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="row">
                    <label>EMAIL:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="select-area">
                    <div>
                        <label>SELECT GAME</label><br>
                        <select name="game">
                            <option value="Neon Circuit">Neon Circuit</option>
                            <option value="Skyforge Islands">Skyforge Islands</option>
                            <option value="Pixel Harvest">Pixel Harvest</option>
                        </select>
                    </div>
                    <div>
                        <label>QUANTITY</label><br>
                        <input type="number" name="quantity" value="1" min="1" style="width: 50px;" required>
                    </div>
                </div>
                <button type="submit" class="btn">SUBMIT ORDER</button>
                <button type="reset" class="btn" style="background-color: #374151; color: white;">CLEAR</button>
            </form>
        </div>
    </div>
</div>

<section id="customer-management">
    <h2>Customer Interest</h2>
    <!-- Menu options -->
    <nav>
        <a href="#add-customer">Add Customer</a>
        <a href="#delete-customer">Delete Customer</a>
        <a href="#list-customers">List Customers</a>
    </nav>

    <h3 id="add-customer">Add Customer</h3>
    <form action="add.php" method="POST">
        <label>Customer ID: <input name="id" required></label><br>
        <label>Full Name: <input name="name" required></label><br>
        <label>Phone: <input name="phone" required></label><br>
        <button type="submit" class="btn">Add Customer</button>
    </form>

    <h3 id="delete-customer">Delete Customer</h3>
    <form action="delete.php" method="POST" onsubmit="return confirm('Delete this customer');">
        <label>Customer ID: <input name="id" required></label>
        <button type="submit" class="btn">Delete Customer</button>
    </form>

    <h3 id="list-customers">List Customers</h3>
    <table border="1">
        <tr><th>ID</th><th>Full Name</th><th>Phone</th></tr>
        <!-- Read each customer from the XML file -->
        <?php foreach ($xml->customer as $customer) { ?>
        <tr>
            <td><?php echo htmlspecialchars($customer["id"]); ?></td>
            <td><?php echo htmlspecialchars($customer->name); ?></td>
            <td><?php echo htmlspecialchars($customer->phone); ?></td>
        </tr>
        <?php } ?>
    </table>
    <p>Total customers: <?php echo count($xml->customer); ?></p>
</section>

</body>
</html>