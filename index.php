<?php
include 'config/db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // পাসওয়ার্ড চেক করা
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('ভুল পাসওয়ার্ড!');</script>";
        }
    } else {
        echo "<script>alert('এই ইউজারনেমে কোনো অ্যাকাউন্ট নেই!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <title>Login - Elon Tread</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 450px;">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-4 text-primary">Elon Tread - লগইন</h3>
        <form action="" method="POST">
            <div class="mb-3">
                <label>ইউজারনেম:</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>পাসওয়ার্ড:</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 mb-3">লগইন করুন</button>
            <p class="text-center">অ্যাকাউন্ট নেই? <a href="register.php">এখানে রেজিস্ট্রেশন করুন</a></p>
        </form>
    </div>
</div>
</body>
</html>