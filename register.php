<?php
include '../auf-sia01-lab-2/db.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $passwd = $_POST['passwd'];
    $fullname = $_POST['fullname'];
    $hashed_password = password_hash($passwd, PASSWORD_DEFAULT);

    try {
        // Check if email already exists
        $checkEmailStmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        if (!$checkEmailStmt) throw new Exception("Prepare failed (Email Check): " . $conn->error);
        
        $checkEmailStmt->bind_param("s", $email);
        $checkEmailStmt->execute();
        $checkEmailStmt->store_result();
        
        // Check if username already exists
        $checkUnameStmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
        if (!$checkUnameStmt) throw new Exception("Prepare failed (Username Check): " . $conn->error);

        $checkUnameStmt->bind_param("s", $username);
        $checkUnameStmt->execute();
        $checkUnameStmt->store_result();

        if ($checkEmailStmt->num_rows > 0) {
            $message = "Email already exists";
            $toastClass = "#007bff"; 
        } 
        elseif ($checkUnameStmt->num_rows > 0) {
            $message = "Username already exists";
            $toastClass = "#007bff"; 
        } 
        else {
            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO users (id, username, email, passwd, fullname) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) throw new Exception("Prepare failed (Insert User): " . $conn->error);

            $stmt->bind_param("sssss", $id, $username, $email, $hashed_password, $fullname);

            if ($stmt->execute()) {
                $message = "Account created successfully";
                $toastClass = "#28a745"; 

                // LOGGING: Successful Registration
                error_log("Event: REGISTRATION_SUCCESS - User: $username - Time: " . date("Y-m-d H:i:s"));
                
            } else {
                throw new Exception("Execution failed: " . $stmt->error);
            }
            $stmt->close();
        }

        $checkEmailStmt->close();
        $checkUnameStmt->close();

    } catch (Exception $e) {
        // ERROR HANDLING: Log the actual error but show friendly message
        error_log("System Error in register.php: " . $e->getMessage());
        $message = "System currently unavailable. Please try again later.";
        $toastClass = "#dc3545"; 
    }

    $conn->close();
}
?>