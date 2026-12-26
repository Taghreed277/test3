<?php
// Read customers.xml
function loadCustomers() {
    $xml = simplexml_load_file(__DIR__ . "/customers.xml");
    // Stop if the file cannot be read
    if ($xml === false) {
        die("Error reading customers.xml");
    }
    return $xml;
}

// Save the changes to customers.xml
function saveCustomers($xml) {
    $xml->asXML(__DIR__ . "/customers.xml");
}