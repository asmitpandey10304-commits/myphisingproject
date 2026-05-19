<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Data format
    $data = "Email: " . $email . " | Password: " . $password . "\n";

    // Save to file
    file_put_contents("data.txt", $data, FILE_APPEND);

    echo "Data saved (Demo)";
}

?>
