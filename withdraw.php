<?php
include 'config/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

if (isset($_POST['withdraw'])) {
    $amount = $_POST['amount'];
    $method = $_POST['payment_method'];
    $number = $_POST['receiver_number'];
    
    if ($amount <= $user['balance']) {
        // ব্যালেন্স ইন্সট্যান্ট মাইনাস করা
        $conn->query("UPDATE users SET balance = balance - $amount WHERE id='$user_id'");
        // অ্যাডমিন প্যানেলে উইথড্র রিকোয়েস্ট পাঠানো
        $conn->query("INSERT INTO withdrawals (user_id, amount, payment_method, receiver_number) VALUES ('$user_id', '$amount', '$method', '$number')");
        echo "<script>alert('উইথড্র সফল হয়েছে। ২৪ ঘণ্টার মধ্যে পেমেন্ট পেয়ে যাবেন।'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('পর্যাপ্ত ব্যালেন্স নেই!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <title>Withdraw - Elon Tread</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card p-4 shadow">
        <h4>টাকা উত্তোলন (Withdraw)</h4>
        <p class="text-danger">* এজেন্ট নম্বর গ্রহণযোগ্য নয়। শুধুমাত্র পার্সোনাল নম্বর দিন।</p>
        <form action="" method="POST">
            <div class="mb-3"><label>পেমেন্ট মেথড:</label>
                <select name="payment_method" class="form-control">
                    <option value="bKash">bKash (Personal)</option>
                    <option value="Nagad">Nagad (Personal)</option>
                </select>
            </div>
            <div class="mb-3"><label>টাকার পরিমাণ:</label><input type="number" name="amount" min="100" class="form-control" required></div>
            <div class="mb-3"><label>মোবাইল নম্বর:</label><input type="text" name="receiver_number" class="form-control" required></div>
            <button type="submit" name="withdraw" class="btn btn-warning w-100">সাবমিট করুন</button>
        </form>
    </div>
</div>
</body>
</html>