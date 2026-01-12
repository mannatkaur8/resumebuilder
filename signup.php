
<?php



session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Method Not Allowed");
}

include 'db.php';

// Get data from form safely
$name = $_POST['name'] ?? '';
$username = $_POST['uname'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['psw'] ?? '';
$confirm_password = $_POST['cpsw'] ?? '';

// Validate required fields
if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
    die("All fields are required.");
}

// Check if passwords match
if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Prepare and execute the insert
    $sql = "INSERT INTO users (name, username, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $username, $email, $hashed_password]);

    // Set session and redirect
    $_SESSION['username'] = $username;
    header("Location: index.html");
    exit();
} catch (PDOException $e) {
    // Handle duplicate username/email or DB error
    if ($e->getCode() == 23000) { // Integrity constraint violation
        echo "Username or email already exists.";
    } else {
        echo "Database error: " . $e->getMessage();
    }
}
