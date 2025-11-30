<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection details
    $dbHost = "localhost";
    $dbUser = "root";
    $dbPass = "";
    $dbName = "user.details";

    // Create a database connection
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    // Check for database connection errors
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Retrieve data from the form
    $name = $_POST["name"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];
    $job = $_POST["job"];
    $skills = $_POST["skills"];
    $altContact = $_POST["altContact"];

    // Insert data into the database (assuming you have a 'users' table)
    $sql = "INSERT INTO employees (name, address, contact, email, gender, job, skills, altContact) 
            VALUES ('$name', '$address', '$contact', '$email', '$gender', '$job', '$skills', '$altContact')";

    if ($conn->query($sql) === TRUE) {
        echo "Record inserted successfully into the database.<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the database connection
    $conn->close();

    // Example: Displaying the data for demonstration
    echo "Name: " . $name . "<br>";
    echo "Address: " . $address . "<br>";
    echo "Contact Number: " . $contact . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Gender: " . $gender . "<br>";
    echo "Your Job: " . $job . "<br>";
    echo "Other Skills: " . $skills . "<br>";
    echo "Alternative Phone Number: " . $altContact . "<br>";
} else {
    echo "Form not submitted!";
}
?>
