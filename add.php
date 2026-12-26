<?php
// Load the XML functions
require "xml_helpers.php";

// Get the values from the form
$id = trim($_POST["id"]);
$name = trim($_POST["name"]);
$phone = trim($_POST["phone"]);

// Open the XML file
$xml = loadCustomers();

// Do not allow a repeated ID
foreach ($xml->customer as $customer) {
    if ((string)$customer["id"] === $id) {
        die("This customer ID already exists.");
    }
}

// Add a new customer element with id, name and phone
$new = $xml->addChild("customer");
$new->addAttribute("id", $id);
$new->addChild("name", htmlspecialchars($name));
$new->addChild("phone", htmlspecialchars($phone));

// Save the file and go back to the page
saveCustomers($xml);
header("Location: game.php#list-customers");
exit;