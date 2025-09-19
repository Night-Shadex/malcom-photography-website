<?php
    // Database configuration
    $serverName = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "e222142";

    // Get form data
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $type = $_POST["type"];
    $event_date = $_POST["date"];
    $location = $_POST["location"];
    $duration = $_POST["duration"];
    $message = $_POST["message"];

    // Create connection
    $conn = new mysqli($serverName, $userName, $password, $dbName);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        echo "Connected successfully<br>";
    }

    // Check if client already exists
    $client_id = null;
    $sql = "SELECT client_id FROM clients WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Client exists, retrieve client_id
        $row = $result->fetch_assoc();
        $client_id = $row["client_id"];
    } else {
        // Insert new client
        $sql = "INSERT INTO clients (name, email, phone) VALUES ('$name', '$email', '$phone')";
        if ($conn->query($sql) === TRUE) {
            $client_id = $conn->insert_id;
            echo "New client record created successfully<br>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
            $conn->close();
            exit;
        }
    }

    // Determine service_id based on type of photography
    $service_id = null;
    $sql = "SELECT service_id FROM services WHERE service_name='$type'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Service exists, retrieve service_id
        $row = $result->fetch_assoc();
        $service_id = $row["service_id"];
    } else {
        // Default to 'other' service or handle as needed
        $service_id = 0; // Assuming 0 is a placeholder for 'other'
    }

    // Insert the enquiry
    $sql = "INSERT INTO enquiries (client_id, service_id, event_date, location, duration, message) 
            VALUES ('$client_id', '$service_id', '$event_date', '$location', '$duration', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Enquiry submitted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the connection
    $conn->close();
?>