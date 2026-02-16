<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ebilihome";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form inputs
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and execute query
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Start session and store user information
            session_start();
            $_SESSION['user_id'] = $user['id'];        // Store user ID
            $_SESSION['username'] = $user['username']; // Store username
            $_SESSION['email'] = $user['email'];       // Store email
            $_SESSION['password'] = $user['password'];       // Store email
            
            // Redirect to a user dashboard or home page
            header("Location: index.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with this username.";
    }
    $stmt->close();
}

$conn->close();
?>
