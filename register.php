<?php
include 'config/db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $referred_by = !empty($_POST['referred_by']) ? $_POST['referred_by'] : null;
    
    // ইউনিক আইডি এবং ইউনিক রেফার কোড জেনারেট করা
    $unique_id = rand(100000, 999999);
    $referral_code = "ELON" . rand(1000, 9999);
    
    $query = "INSERT INTO users (unique_id, name, username, password, referral_code, referred_by) VALUES ('$unique_id', '$name', '$username', '$password', '$referral_code', '$referred_by')";
    
    if ($conn->query($query)) {
        if ($referred_by) {
            // অ্যাডমিন প্যানেলে নোটিফিকেশনের জন্য রেফারেল ডাটা পেন্ডিং রাখা
            $conn->query("INSERT INTO referrals (referrer_code, referee_id) VALUES ('$referred_by', '$unique_id')");
        }
        echo "<script>alert('Registration Successful! Your ID: $unique_id'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <title>Registration - Elon Tread</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-4">রেজিস্ট্রেশন করুন</h3>
        <form action="" method="POST">
            <div class="mb-3"><label>আপনার নাম:</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label>ইউজারনেম:</label><input type="text" name="username" class="form-control" required></div>
            <div class="mb-3"><label>পাসওয়ার্ড:</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label>রেফার কোড (ঐচ্ছিক - ৫০ টাকা রেজিস্ট্রেশন ফি প্রযোজ্য):</label><input type="text" name="referred_by" class="form-control"></div>
            <button type="submit" name="register" class="btn btn-primary w-100">অ্যাকাউন্ট তৈরি করুন</button>
        </form>
    </div>
</div>
</body>
</html>