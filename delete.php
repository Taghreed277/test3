<?php
// Load the XML functions
require "xml_helpers.php";

// Get the ID from the form
$id = trim($_POST["id"]);

// Open the XML file
$xml = loadCustomers();

// Search for the customer by ID
$i = 0;
foreach ($xml->customer as $customer) {
    if ((string)$customer["id"] === $id) {
        // Remove this customer only, then save
        unset($xml->customer[$i]);
        saveCustomers($xml);
        header("Location: game.php#list-customers");
        exit;
    }
    $i++;
}

die("Customer not found.");