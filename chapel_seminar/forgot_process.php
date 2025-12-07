<?php
// forgot_process.php - Generates Reset Token

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ChapelSeminarDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // 1. Check if email exists
    $stmt = $conn->prepare("SELECT UserID FROM StaffUser WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // 2. Generate Token (Random 32-char string)
        $token = bin2hex(random_bytes(16));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour")); // Expires in 1 hour

        // 3. Save Token to DB
        $update = $conn->prepare("UPDATE StaffUser SET ResetToken = ?, ResetExpires = ? WHERE Email = ?");
        $update->bind_param("sss", $token, $expiry, $email);
        
        if ($update->execute()) {
            // --- DEVELOPMENT MODE: Show Link on Screen ---
            // In a real live server, you would use mail() here.
            $link = "http://localhost/chapel_seminar/reset_password.php?token=" . $token;
            
            echo "<div style='font-family: sans-serif; padding: 20px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; max-width: 600px; margin: 50px auto; border-radius: 8px;'>
                    <h3>Simulated Email</h3>
                    <p>Since you are on localhost, we cannot send a real email.</p>
                    <p><strong>Click this link to reset your password:</strong></p>
                    <a href='$link' style='color: blue; text-decoration: underline;'>$link</a>
                  </div>";
        } else {
            echo "Database error.";
        }
    } else {
        echo "<script>alert('Email not found in our system.'); window.history.back();</script>";
    }
}
$conn->close();
?>