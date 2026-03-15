<?php
session_start();
include("db.php");

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email'] ?? '');
    $student_no = trim($_POST['student_no'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$student_no || !$password) {
        $message = "<span style='color:red'>Student number and password are required.</span>";
    } elseif (!str_ends_with($email, "@student.fatima.edu.ph")) {
        $message = "<span style='color:red'>Please use your Fatima Google Account only.</span>";
    } else {

        // Check if student_no exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE student_no = ?");
        $stmt->bind_param("s", $student_no);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if email exists
        $stmt_email = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt_email->bind_param("s", $email);
        $stmt_email->execute();
        $result_email = $stmt_email->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if ($user['email'] !== $email) {
                $message = "<span style='color:red'>Email does not match the student number.</span>";
            } elseif ($user['password'] !== $password) {
                $message = "<span style='color:red'>Incorrect credentials. Try again.</span>";
            } else {
                // ✅ Save session info including role
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['student_no'] = $user['student_no'];
                $_SESSION['role'] = $user['role'];

                $message = "<span style='color:green'>Login successful! Redirecting...</span>";

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("refresh:1;url=admin_reservations.php");
                } else {
                    header("refresh:1;url=rooms.php");
                }
            }
        } elseif ($result_email->num_rows > 0) {
            $message = "<span style='color:red'>Incorrect credentials. Try again.</span>";
        } else {
            // New student - insert
            $stmt_insert = $conn->prepare("INSERT INTO users (email, student_no, password, role, created_at) VALUES (?, ?, ?, 'student', NOW())");
            $stmt_insert->bind_param("sss", $email, $student_no, $password);

            if ($stmt_insert->execute()) {
                $_SESSION['user_id'] = $stmt_insert->insert_id;
                $_SESSION['email'] = $email;
                $_SESSION['student_no'] = $student_no;
                $_SESSION['role'] = 'student';

                $message = "<span style='color:green'>Registration successful! Redirecting...</span>";
                header("refresh:1;url=rooms.php");
            } else {
                $message = "<span style='color:red'>Error: " . $stmt_insert->error . "</span>";
            }
        }

        $stmt->close();
        $stmt_email->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | FORUM</title>
<link rel="stylesheet" href="css/style.css">
<style>
body, html { height:100%; margin:0; font-family: Arial,sans-serif; background: url('Images/bg_main.png') no-repeat center center fixed; background-size: cover; }
.overlay { position: fixed; top:0; left:0; width:100%; height:100%; background-color: rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; }
.login-box { background-color: rgba(255,255,255,0.95); padding:40px 50px; border-radius:10px; text-align:center; max-width:400px; width:90%; box-shadow:0 8px 16px rgba(0,0,0,0.3);}
.login-box h1 { font-size:28px; margin-bottom:20px; color:#288a0f; }
.login-box p { font-size:16px; margin-bottom:20px; color:#333; }
.login-box input { width:100%; padding:12px; margin:8px 0; border:1px solid #ccc; border-radius:5px; font-size:14px; }
.login-box button { width:100%; padding:12px; border:none; border-radius:5px; background-color:#288a0f; color:white; font-size:16px; cursor:pointer; margin-top:10px; transition:0.3s; }
.login-box button:hover { background-color:#1f6e0c; }
#loginMessage { margin-top:10px; font-size:14px; height:18px; }
</style>
</head>
<body>
<div class="overlay">
    <div class="login-box">
        <h1>FORUM</h1>
        <p>Login with your Fatima Google Account</p>
        <form method="POST" id="loginForm">
            <input type="email" name="email" placeholder="Enter your Fatima email" required>
            <input type="text" name="student_no" placeholder="Enter 11-digit student number" maxlength="11" required>
            <input type="password" name="password" placeholder="Enter password" required>
            <button type="submit">Login / Register</button>
        </form>
        <div id="loginMessage"><?php echo $message; ?></div>
    </div>
</div>

<script>
// Auto-hide message after 3 seconds
const msg = document.getElementById('loginMessage');
if(msg.textContent.trim() !== "") {
    setTimeout(() => { msg.textContent = ""; }, 3000);
}
</script>
</body>
</html>