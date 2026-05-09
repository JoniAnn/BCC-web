<?php
// Configuration for XAMPP MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "aboutbccdb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize data
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='text-align:center; margin-top:50px;'>";
        echo "<h1>Thank You, $name!</h1>";
        echo "<p>Your message regarding '$subject' has been saved.</p>";
        echo "<a href='index.php'>Return to Home</a>";
        echo "</div>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>