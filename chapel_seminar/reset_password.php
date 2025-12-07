<?php
// reset_password.php - The Form to Enter New Password

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ChapelSeminarDB";

$conn = new mysqli($servername, $username, $password, $dbname);

$token = $_GET['token'] ?? '';
$error = "";
$valid_request = false;

// 1. Verify Token on Page Load
if (!empty($token)) {
    $stmt = $conn->prepare("SELECT UserID FROM StaffUser WHERE ResetToken = ? AND ResetExpires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $valid_request = true;
    } else {
        $error = "Invalid or expired reset link.";
    }
} else {
    $error = "No token provided.";
}

// 2. Handle Password Update Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['new_password'])) {
    $newToken = $_POST['token_check'];
    $newPass = $_POST['new_password'];
    
    // Hash new password
    $hashed = password_hash($newPass, PASSWORD_DEFAULT);
    
    // Update DB and Clear Token so it can't be used again
    $update = $conn->prepare("UPDATE StaffUser SET PasswordHash = ?, ResetToken = NULL, ResetExpires = NULL WHERE ResetToken = ?");
    $update->bind_param("ss", $hashed, $newToken);
    
    if ($update->execute()) {
        echo "<script>alert('Password Reset Successful! You can now login.'); window.location.href='login.html';</script>";
        exit;
    } else {
        $error = "Failed to update password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center font-[Inter]">

    <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8 border border-gray-100">
        
        <?php if ($valid_request): ?>
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Set New Password</h2>
                <p class="text-sm text-gray-500 mt-2">Create a strong password for your account</p>
            </div>

            <form method="POST" class="space-y-6">
                <input type="hidden" name="token_check" value="<?php echo htmlspecialchars($token); ?>">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" name="new_password" required minlength="6"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit" 
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Update Password
                </button>
            </form>

        <?php else: ?>
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Link Invalid</h3>
                <p class="mt-2 text-sm text-gray-500"><?php echo $error; ?></p>
                <div class="mt-6">
                    <a href="forgot_password.html" class="font-medium text-blue-600 hover:text-blue-500">Try sending a new link &rarr;</a>
                </div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>