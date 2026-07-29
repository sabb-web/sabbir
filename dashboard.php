<?php
include 'config/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

// রেফারেল কাউন্ট
$ref_code = $user['referral_code'];
$total_ref = $conn->query("SELECT COUNT(*) as total FROM referrals WHERE referrer_code='$ref_code' AND status='approved'")->fetch_assoc()['total'];

// রেফারেল বোনাস ক্লেইম করা
if (isset($_POST['claim_ref'])) {
    $pending_ref = $conn->query("SELECT * FROM referrals WHERE referrer_code='$ref_code' AND status='approved'");
    while ($row = $pending_ref->fetch_assoc()) {
        $ref_id = $row['id'];
        $conn->query("UPDATE users SET balance = balance + 30 WHERE id='$user_id'");
        $conn->query("UPDATE referrals SET status='claimed' WHERE id='$ref_id'");
    }
    header("Location: dashboard.php");
}

// ইনভেস্টমেন্ট প্ল্যান রিকোয়েস্ট সাবমিট
if (isset($_POST['buy_plan'])) {
    $p_name = $_POST['plan_name'];
    $p_price = $_POST['plan_price'];
    $p_earn = $_POST['daily_earning'];
    $method = $_POST['payment_method'];
    $number = $_POST['sender_number'];
    $trx = $_POST['trx_id'];
    
    $conn->query("INSERT INTO user_plans (user_id, plan_name, plan_price, daily_earning, payment_method, sender_number, trx_id) VALUES ('$user_id', '$p_name', '$p_price', '$p_earn', '$method', '$number', '$trx')");
    echo "<script>alert('আপনার পেমেন্ট রিকোয়েস্ট জমা হয়েছে। ২৪ ঘণ্টার মধ্যে একটিভেট হবে।');</script>";
}

// ডেইলি ইনকাম ক্লেইম করা
if (isset($_POST['claim_daily'])) {
    $plan_id = $_POST['plan_id'];
    $plan = $conn->query("SELECT * FROM user_plans WHERE id='$plan_id'")->fetch_assoc();
    
    // চেক করা ২৪ ঘণ্টা পার হয়েছে কিনা
    $last_claimed = strtotime($plan['last_claimed_at']);
    if (!$plan['last_claimed_at'] || (time() - $last_claimed) >= 86400) {
        $earning = $plan['daily_earning'];
        $conn->query("UPDATE users SET balance = balance + $earning WHERE id='$user_id'");
        $conn->query("UPDATE user_plans SET last_claimed_at = NOW() WHERE id='$plan_id'");
        echo "<script>alert('টাকা সফলভাবে মেইন ব্যালেন্সে যোগ হয়েছে!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('আপনি ইতিমধ্যে আজ ক্লেইম করেছেন! ২৪ ঘণ্টা পর আবার চেষ্টা করুন।');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <title>Dashboard - Elon Tread</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container my-4">
    <!-- প্রোফাইল কার্ড -->
    <div class="card p-3 mb-4 shadow-sm bg-dark text-white">
        <h4>স্বাগতম, <?php echo $user['name']; ?></h4>
        <p>ইউজার আইডি: <strong><?php echo $user['unique_id']; ?></strong> | রেফারেল কোড: <strong><?php echo $user['referral_code']; ?></strong></p>
        <h2>ব্যালেন্স: ৳<?php echo $user['balance']; ?></h2>
        <p>মোট সফল রেফারেল: <?php echo $total_ref; ?></p>
        
        <!-- রেফারেল ক্লেইম বাটন -->
        <form action="" method="POST">
            <button type="submit" name="claim_ref" class="btn btn-warning btn-sm">রেফারেল বোনাস ক্লেইম করুন</button>
        </form>
    </div>

    <!-- ডেইলি ক্লেইম সেকশন -->
    <div class="card p-3 mb-4 shadow-sm">
        <h5>আপনার একটিভ প্ল্যানসমূহ (ডেইলি টাস্ক)</h5>
        <?php
        $active_plans = $conn->query("SELECT * FROM user_plans WHERE user_id='$user_id' AND status='active'");
        if ($active_plans->num_rows > 0) {
            while ($ap = $active_plans->fetch_assoc()) {
                $time_diff = time() - strtotime($ap['last_claimed_at']);
                $can_claim = (!$ap['last_claimed_at'] || $time_diff >= 86400);
                echo "<div class='d-flex justify-content-between align-items-center border-bottom py-2'>";
                echo "<span>".$ap['plan_name']." (ডেইলি আয়: ৳".$ap['daily_earning'].")</span>";
                if ($can_claim) {
                    echo "<form method='POST'><input type='hidden' name='plan_id' value='".$ap['id']."'><button type='submit' name='claim_daily' class='btn btn-success btn-sm'>Claim ৳".$ap['daily_earning']."</button></form>";
                } else {
                    $remaining = 86400 - $time_diff;
                    echo "<button class='btn btn-secondary btn-sm' disabled>Claimed (Next in ".round($remaining/3600)."h)</button>";
                }
                echo "</div>";
            }
        } else { echo "<p class='text-muted'>কোন একটিভ প্ল্যান নেই।</p>"; }
        ?>
    </div>

    <!-- ইনভেস্টমেন্ট প্ল্যানসমূহ -->
    <h4 class="mb-3">ইনভেস্টমেন্ট প্ল্যানসমূহ</h4>
    <div class="row">
        <?php
        $plans = [
            ['Invest on Elon Tread', 500, 50],
            ['Elon Gold', 1000, 100],
            ['Elon Space', 1500, 150],
            ['Elon Stocks', 2000, 200]
        ];
        foreach ($plans as $p) {
            echo "
            <div class='col-md-3 mb-3'>
                <div class='card text-center p-3 shadow-sm'>
                    <h5>{$p[0]}</h5>
                    <p class='text-primary fw-bold'>মূল্য: ৳{$p[1]}</p>
                    <p>দৈনিক আয়: ৳{$p[2]}</p>
                    <button class='btn btn-outline-primary buy-btn' data-name='{$p[0]}' data-price='{$p[1]}' data-earn='{$p[2]}'>কিনুন</button>
                </div>
            </div>";
        }
        ?>
    </div>

    <!-- পেমেন্ট গেটওয়ে (স্ক্রোল ডাউন হয়ে এখানে আসবে) -->
    <div id="payment-section" class="card p-4 mt-4 shadow" style="display:none;">
        <h4 class="text-danger">পেমেন্ট গেটওয়ে</h4>
        <p class="text-muted">নিচের যেকোনো একটি নম্বরে শুধুমাত্র <strong>Send Money</strong> করুন।</p>
        <div class="row bg-warning p-2 rounded text-dark mb-3">
            <div class="col-6"><strong>bKash (Personal):</strong> 017XXXXXXXX</div>
            <div class="col-6"><strong>Nagad (Personal):</strong> 019XXXXXXXX</div>
        </div>
        <form action="" method="POST">
            <input type="hidden" name="plan_name" id="p_name">
            <input type="hidden" name="plan_price" id="p_price">
            <input type="hidden" name="daily_earning" id="p_earn">
            
            <div class="mb-3"><label>পেমেন্ট মেথড:</label>
                <select name="payment_method" class="form-control" required>
                    <option value="bKash">bKash</option>
                    <option value="Nagad">Nagad</option>
                </select>
            </div>
            <div class="mb-3"><label>যে নম্বর থেকে টাকা পাঠিয়েছেন:</label><input type="text" name="sender_number" class="form-control" required></div>
            <div class="mb-3"><label>ট্রানজেকশন আইডি (TrxID):</label><input type="text" name="trx_id" class="form-control" required></div>
            <button type="submit" name="buy_plan" class="btn btn-danger w-100">পেমেন্ট নিশ্চিত করুন</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.buy-btn').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('p_name').value = this.getAttribute('data-name');
        document.getElementById('p_price').value = this.getAttribute('data-price');
        document.getElementById('p_earn').value = this.getAttribute('data-earn');
        
        let pSec = document.getElementById('payment-section');
        pSec.style.display = 'block';
        pSec.scrollIntoView({ behavior: 'smooth' });
    });
});
</script>
</body>
</html>