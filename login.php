<?php
include '../auf-sia01-lab-2/db.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['passwd'];

    try {
        // Prepare and execute
        $stmt = $conn->prepare("SELECT passwd FROM users WHERE username = ?");
        
        // Check if prepare failed
        if (!$stmt) {
            throw new Exception("Database Prepare Error: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($db_password);
            $stmt->fetch();

            if (password_verify($password, $db_password)) {
                $message = "Login successful";
                $toastClass = "bg-success";
                
                // LOGGING: Successful Login
                error_log("Event: LOGIN_SUCCESS - User: $username - Time: " . date("Y-m-d H:i:s"));

                // Start the session and redirect
                session_start();
                $_SESSION['username'] = $username;
                header("Location: welcome.php");
                exit();
            } else {
                $message = "Incorrect password";
                $toastClass = "bg-danger";
                
                // LOGGING: Failed Login (Password)
                error_log("Event: LOGIN_FAILED - User: $username - Reason: Incorrect Password - Time: " . date("Y-m-d H:i:s"));
            }
        } else {
            $message = "Username not found";
            $toastClass = "bg-warning";

            // LOGGING: Failed Login (Username)
            error_log("Event: LOGIN_FAILED - User: $username - Reason: Username not found - Time: " . date("Y-m-d H:i:s"));
        }

        $stmt->close();
        
    } catch (Exception $e) {
        // ERROR HANDLING: Log the actual error but show friendly message
        error_log("System Error in login.php: " . $e->getMessage());
        $message = "System currently unavailable. Please try again later.";
        $toastClass = "bg-danger";
    }

    $conn->close();
}
?>